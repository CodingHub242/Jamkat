<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    use HandlesPublicUploads;

    public function index(Request $request)
    {
        $query = Customer::with('user')
            ->withCount('orders')
            ->withSum('orders', 'total');

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        $customers = $query->latest()->paginate(20)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function create()
    {
        $users = User::whereDoesntHave('customer')->orderBy('name')->get();
        return view('admin.customers.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female,other',
            'avatar' => 'nullable|image|max:2048',
            'status' => 'required|in:active,inactive,blocked',
            'preferences' => 'nullable|array',
        ]);

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $this->storePublicFile($request->file('avatar'), 'customers');
        }

        // If user_id not provided, create a user account
        if (empty($validated['user_id'])) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make(Str::random(12)),
                'phone' => $validated['phone'] ?? null,
            ]);
            $validated['user_id'] = $user->id;
        }

        Customer::create($validated);

        return redirect()->route('admin.customers.index')
            ->with('success', 'Customer created successfully.');
    }

    public function show(Customer $customer)
    {
        $customer->load('user', 'orders.items.product', 'orders.items.service');
        return view('admin.customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        $users = User::whereDoesntHave('customer')
            ->orWhere('id', $customer->user_id)
            ->orderBy('name')
            ->get();
        return view('admin.customers.edit', compact('customer', 'users'));
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email,' . $customer->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female,other',
            'avatar' => 'nullable|image|max:2048',
            'status' => 'required|in:active,inactive,blocked',
            'preferences' => 'nullable|array',
            'remove_avatar' => 'nullable|boolean',
        ]);

        if ($request->hasFile('avatar')) {
            if ($customer->avatar) {
                $this->deletePublicFile($customer->avatar);
            }
            $validated['avatar'] = $this->storePublicFile($request->file('avatar'), 'customers');
        } elseif ($request->boolean('remove_avatar')) {
            if ($customer->avatar) {
                $this->deletePublicFile($customer->avatar);
            }
            $validated['avatar'] = null;
        }

        $customer->update($validated);

        return redirect()->route('admin.customers.index')
            ->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        if ($customer->avatar) {
            $this->deletePublicFile($customer->avatar);
        }

        $customer->delete();

        return redirect()->route('admin.customers.index')
            ->with('success', 'Customer deleted successfully.');
    }
}