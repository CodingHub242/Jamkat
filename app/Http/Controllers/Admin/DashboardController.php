<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Service;
use App\Models\TrainingCourse;
use App\Models\TrainingEnrollment;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Overview stats
        $stats = [
            'total_customers' => Customer::count(),
            'active_customers' => Customer::where('status', 'active')->count(),
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_revenue' => Order::where('payment_status', 'paid')->sum('total'),
            'monthly_revenue' => Order::where('payment_status', 'paid')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('total'),
            'total_products' => Product::count(),
            'active_products' => Product::where('is_active', true)->count(),
            'low_stock_products' => Product::where('track_inventory', true)
                ->whereRaw('stock_quantity <= low_stock_threshold')->count(),
            'total_services' => Service::count(),
            'active_services' => Service::where('is_active', true)->count(),
            'total_categories' => Category::count(),
            'total_training_courses' => TrainingCourse::count(),
            'published_courses' => TrainingCourse::where('is_published', true)->count(),
            'total_enrollments' => TrainingEnrollment::count(),
            'active_enrollments' => TrainingEnrollment::where('status', 'active')->count(),
        ];

        // Recent orders
        $recentOrders = Order::with('customer')
            ->latest()
            ->limit(10)
            ->get();

        // Recent customers
        $recentCustomers = Customer::latest()
            ->limit(10)
            ->get();

        // Recent enrollments
        $recentEnrollments = TrainingEnrollment::with(['user', 'course'])
            ->latest()
            ->limit(10)
            ->get();

        // Orders by status
        $ordersByStatus = Order::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        // Revenue by month (last 6 months)
        $monthlyRevenue = Order::where('payment_status', 'paid')
            ->where('created_at', '>=', now()->subMonths(6))
            ->select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(total) as revenue')
            )
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get()
            ->map(function ($item) {
                return [
                    'label' => date('M Y', mktime(0, 0, 0, $item->month, 1, $item->year)),
                    'revenue' => $item->revenue,
                ];
            });

        // Top selling products
        $topProducts = Product::withCount(['orderItems as total_sold' => function ($q) {
                $q->whereHas('order', fn($oq) => $oq->where('payment_status', 'paid'));
            }])
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        // Training enrollment stats
        $enrollmentStats = TrainingEnrollment::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentOrders',
            'recentCustomers',
            'recentEnrollments',
            'ordersByStatus',
            'monthlyRevenue',
            'topProducts',
            'enrollmentStats'
        ));
    }
}