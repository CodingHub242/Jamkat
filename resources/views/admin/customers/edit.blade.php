@extends('dashboard.layout')

@section('title', 'Edit Customer')
@section('page-title', 'Edit Customer')

@section('content')
    <div class="panel" style="max-width:700px;">
        <form method="POST" action="{{ route('admin.customers.update', $customer) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            
            <div class="form-grid">
                <div class="field full">
                    <label>User Account</label>
                    <select name="user_id">
                        <option value="">None</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ $customer->user_id == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field full">
                    <label>Full Name</label>
                    <input type="text" name="name" value="{{ $customer->name }}" required>
                </div>

                <div class="field">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ $customer->email }}" required>
                </div>

                <div class="field">
                    <label>Phone</label>
                    <input type="tel" name="phone" value="{{ $customer->phone }}">
                </div>

                <div class="field full">
                    <label>Address</label>
                    <textarea name="address" rows="2">{{ $customer->address }}</textarea>
                </div>

                <div class="field">
                    <label>Date of Birth</label>
                    <input type="date" name="date_of_birth" value="{{ $customer->date_of_birth?->format('Y-m-d') }}">
                </div>

                <div class="field">
                    <label>Gender</label>
                    <select name="gender">
                        <option value="">Select</option>
                        <option value="male" {{ $customer->gender === 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ $customer->gender === 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other" {{ $customer->gender === 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>

                <div class="field full">
                    <label>Current Avatar</label>
                    @if($customer->avatar)
                        <div style="margin-bottom:8px;">
                            <img src="{{ asset($customer->avatar) }}" alt="" style="width:80px;height:80px;border-radius:50%;object-fit:cover;">
                        </div>
                        <label style="display:flex;align-items:center;gap:8px;cursor:pointer;color:var(--danger);">
                            <input type="checkbox" name="remove_avatar" value="1"> Remove avatar
                        </label>
                    @else
                        <p class="muted">No avatar</p>
                    @endif
                </div>

                <div class="field full">
                    <label>New Avatar</label>
                    <input type="file" name="avatar" accept="image/*">
                </div>

                <div class="field full">
                    <label>Status</label>
                    <select name="status" required>
                        <option value="active" {{ $customer->status === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $customer->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="blocked" {{ $customer->status === 'blocked' ? 'selected' : '' }}>Blocked</option>
                    </select>
                </div>

                <div class="field full">
                    <label>Preferences (JSON)</label>
                    <textarea name="preferences" rows="2">{{ $customer->preferences ? json_encode($customer->preferences, JSON_PRETTY_PRINT) : '' }}</textarea>
                </div>
            </div>

            <div class="modal-foot">
                <a href="{{ route('admin.customers.index') }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Customer</button>
            </div>
        </form>
    </div>
@endsection