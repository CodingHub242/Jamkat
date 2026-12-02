@extends('dashboard.layout')

@section('title', 'My Profile')
@section('page-title', 'Profile')

@section('content')
    <div class="panel" style="max-width:700px;">
        <h3 style="margin:0 0 24px;">Profile Information</h3>
        
        <form method="POST" action="{{ route('customer.profile.update') }}">
            @csrf
            @method('PUT')
            
            <div class="form-grid">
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
                    <label>Address</label>
                    <textarea name="address" rows="2">{{ $customer->address }}</textarea>
                </div>
            </div>
            
            <div class="modal-foot" style="justify-content:flex-end;margin-top:24px;padding-top:16px;border-top:1px solid var(--line);">
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </div>
        </form>
        
        {{-- Change Password --}}
        <div style="margin-top:40px;padding-top:24px;border-top:1px solid var(--line);">
            <h3 style="margin:0 0 16px;">Change Password</h3>
            <form method="POST" action="{{ route('customer.password.update') }}">
                @csrf
                <div class="form-grid">
                    <div class="field full">
                        <label>Current Password</label>
                        <input type="password" name="current_password" required>
                    </div>
                    <div class="field">
                        <label>New Password</label>
                        <input type="password" name="password" required minlength="8">
                    </div>
                    <div class="field">
                        <label>Confirm Password</label>
                        <input type="password" name="password_confirmation" required minlength="8">
                    </div>
                </div>
                <div class="modal-foot" style="justify-content:flex-end;margin-top:16px;">
                    <button type="submit" class="btn btn-primary">Update Password</button>
                </div>
            </form>
        </div>
    </div>
@endsection