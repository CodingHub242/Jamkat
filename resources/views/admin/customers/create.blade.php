@extends('dashboard.layout')

@section('title', 'Create Customer')
@section('page-title', 'New Customer')

@section('content')
    <div class="panel" style="max-width:700px;">
        <form method="POST" action="{{ route('admin.customers.store') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="form-grid">
                <div class="field full">
                    <label>User Account (Optional)</label>
                    <select name="user_id">
                        <option value="">Create new user account</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="field full">
                    <label>Full Name</label>
                    <input type="text" name="name" required placeholder="e.g., Ama Mensah">
                </div>

                <div class="field">
                    <label>Email</label>
                    <input type="email" name="email" required placeholder="name@example.com">
                </div>

                <div class="field">
                    <label>Phone</label>
                    <input type="tel" name="phone" placeholder="+233 ...">
                </div>

                <div class="field full">
                    <label>Address</label>
                    <textarea name="address" rows="2" placeholder="Full address..."></textarea>
                </div>

                <div class="field">
                    <label>Date of Birth</label>
                    <input type="date" name="date_of_birth">
                </div>

                <div class="field">
                    <label>Gender</label>
                    <select name="gender">
                        <option value="">Select</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <div class="field full">
                    <label>Avatar</label>
                    <input type="file" name="avatar" accept="image/*">
                </div>

                <div class="field full">
                    <label>Status</label>
                    <select name="status" required>
                        <option value="active" selected>Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="blocked">Blocked</option>
                    </select>
                </div>

                <div class="field full">
                    <label>Preferences (JSON)</label>
                    <textarea name="preferences" rows="2" placeholder='{"newsletter": true, "sms_notifications": false}'></textarea>
                </div>
            </div>

            <div class="modal-foot">
                <a href="{{ route('admin.customers.index') }}" class="btn btn-outline btn-sm" style="color:var(--ink);border-color:var(--line);">Cancel</a>
                <button type="submit" class="btn btn-primary">Create Customer</button>
            </div>
        </form>
    </div>
@endsection