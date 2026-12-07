@extends('dashboard.layout')

@section('title', 'Edit Customer')
@section('page-title', 'Edit Customer')

@push('styles')
<style>
    .customer-form-page {
        max-width: 850px;
    }

    .customer-form-page .form-intro {
        margin: 0 0 22px;
        color: var(--muted);
        font-size: 12px;
    }

    .customer-form-page .form-section {
        padding: 22px 0;
        border-top: 1px solid var(--line);
    }

    .customer-form-page .form-section:first-of-type {
        padding-top: 0;
        border-top: 0;
    }

    .customer-form-page .section-title {
        margin: 0 0 5px;
        color: var(--ink);
        font-size: 14px;
        font-weight: 700;
    }

    .customer-form-page .section-description {
        margin: 0 0 18px;
        color: var(--muted);
        font-size: 11px;
    }

    .customer-form-page .field input,
    .customer-form-page .field select,
    .customer-form-page .field textarea {
        min-height: 40px;
    }

    .customer-form-page .field textarea {
        resize: vertical;
    }

    .customer-form-page .form-hint {
        display: block;
        margin-top: 6px;
        color: var(--muted);
        font-size: 10px;
    }

    .customer-form-page .current-avatar {
        display: block;
        width: 76px;
        height: 76px;
        margin-bottom: 12px;
        border: 1px solid var(--line);
        border-radius: 9px;
        object-fit: cover;
    }

    .customer-form-page .remove-avatar {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--danger);
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .customer-form-page .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        padding-top: 20px;
        border-top: 1px solid var(--line);
    }

    @media(max-width: 600px) {
        .customer-form-page .form-actions {
            flex-direction: column-reverse;
        }

        .customer-form-page .form-actions .btn {
            width: 100%;
            text-align: center;
        }
    }
</style>
@endpush

@section('content')

<div class="customer-form-page">

    <div class="page-head">

        <div>
            <h2>Edit Customer</h2>
            <p>
                Update the account information for {{ $customer->name }}.
            </p>
        </div>

        <a href="{{ route('admin.customers.show', $customer) }}"
           class="btn btn-outline btn-sm">
            View Customer
        </a>

    </div>

    <div class="panel">

        <p class="form-intro">
            Update the customer's information below and save your changes.
        </p>

        <form method="POST"
              action="{{ route('admin.customers.update', $customer) }}"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            {{-- Account association --}}

            <div class="form-section">

                <h3 class="section-title">
                    Account Association
                </h3>

                <p class="section-description">
                    Manage the user account linked to this customer.
                </p>

                <div class="form-grid">

                    <div class="field full">

                        <label for="user_id">
                            User Account
                        </label>

                        <select name="user_id" id="user_id">

                            <option value="">None</option>

                            @foreach($users as $user)

                                <option
                                    value="{{ $user->id }}"
                                    {{ old('user_id', $customer->user_id) == $user->id ? 'selected' : '' }}
                                >
                                    {{ $user->name }} ({{ $user->email }})
                                </option>

                            @endforeach

                        </select>

                    </div>

                </div>

            </div>

            {{-- Personal information --}}

            <div class="form-section">

                <h3 class="section-title">
                    Personal Information
                </h3>

                <p class="section-description">
                    Update the customer's personal and contact information.
                </p>

                <div class="form-grid">

                    <div class="field full">

                        <label for="name">
                            Full Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name', $customer->name) }}"
                            required
                        >

                        @error('name')
                            <small class="form-hint" style="color:var(--danger);">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                    <div class="field">

                        <label for="email">
                            Email Address
                        </label>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email', $customer->email) }}"
                            required
                        >

                        @error('email')
                            <small class="form-hint" style="color:var(--danger);">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                    <div class="field">

                        <label for="phone">
                            Phone Number
                        </label>

                        <input
                            type="tel"
                            name="phone"
                            id="phone"
                            value="{{ old('phone', $customer->phone) }}"
                        >

                    </div>

                    <div class="field full">

                        <label for="address">
                            Residential Address
                        </label>

                        <textarea
                            name="address"
                            id="address"
                            rows="3"
                        >{{ old('address', $customer->address) }}</textarea>

                    </div>

                    <div class="field">

                        <label for="date_of_birth">
                            Date of Birth
                        </label>

                        <input
                            type="date"
                            name="date_of_birth"
                            id="date_of_birth"
                            value="{{ old('date_of_birth', $customer->date_of_birth?->format('Y-m-d')) }}"
                        >

                    </div>

                    <div class="field">

                        <label for="gender">
                            Gender
                        </label>

                        <select name="gender" id="gender">

                            <option value="">Select</option>

                            <option value="male"
                                {{ old('gender', $customer->gender) === 'male' ? 'selected' : '' }}>
                                Male
                            </option>

                            <option value="female"
                                {{ old('gender', $customer->gender) === 'female' ? 'selected' : '' }}>
                                Female
                            </option>

                            <option value="other"
                                {{ old('gender', $customer->gender) === 'other' ? 'selected' : '' }}>
                                Other
                            </option>

                        </select>

                    </div>

                </div>

            </div>

            {{-- Profile and status --}}

            <div class="form-section">

                <h3 class="section-title">
                    Profile & Account Status
                </h3>

                <p class="section-description">
                    Manage the customer's profile image and account status.
                </p>

                <div class="form-grid">

                    <div class="field full">

                        <label>Current Profile Image</label>

                        @if($customer->avatar)

                            <img
                                src="{{ asset($customer->avatar) }}"
                                alt="Current customer profile"
                                class="current-avatar"
                            >

                            <label class="remove-avatar">

                                <input
                                    type="checkbox"
                                    name="remove_avatar"
                                    value="1"
                                    {{ old('remove_avatar') ? 'checked' : '' }}
                                >

                                Remove current image

                            </label>

                        @else

                            <span class="form-hint">
                                No profile image has been uploaded.
                            </span>

                        @endif

                    </div>

                    <div class="field full">

                        <label for="avatar">
                            Upload New Profile Image
                        </label>

                        <input
                            type="file"
                            name="avatar"
                            id="avatar"
                            accept="image/*"
                        >

                    </div>

                    <div class="field full">

                        <label for="status">
                            Account Status
                        </label>

                        <select name="status" id="status" required>

                            <option value="active"
                                {{ old('status', $customer->status) === 'active' ? 'selected' : '' }}>
                                Active
                            </option>

                            <option value="inactive"
                                {{ old('status', $customer->status) === 'inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>

                            <option value="blocked"
                                {{ old('status', $customer->status) === 'blocked' ? 'selected' : '' }}>
                                Blocked
                            </option>

                        </select>

                    </div>

                </div>

            </div>

            {{-- Preferences --}}

            <div class="form-section">

                <h3 class="section-title">
                    Customer Preferences
                </h3>

                <p class="section-description">
                    Update optional customer preferences stored in JSON format.
                </p>

                <div class="form-grid">

                    <div class="field full">

                        <label for="preferences">
                            Preferences (JSON)
                        </label>

                        <textarea
                            name="preferences"
                            id="preferences"
                            rows="5"
                        >{{ old('preferences', $customer->preferences ? json_encode($customer->preferences, JSON_PRETTY_PRINT) : '') }}</textarea>

                        @error('preferences')
                            <small class="form-hint" style="color:var(--danger);">
                                {{ $message }}
                            </small>
                        @enderror

                    </div>

                </div>

            </div>

            {{-- Actions --}}

            <div class="form-actions">

                <a href="{{ route('admin.customers.show', $customer) }}"
                   class="btn btn-outline">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    Save Changes
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
