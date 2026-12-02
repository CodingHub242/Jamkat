@extends('tuition.layout')

@section('title', 'Enroll Now')

@section('styles')
<style>
    :root {
        --primary-color: #C65D3B;
        --secondary-color: #2c301c;
        --accent-color: #D97A4A;
        --success-color: #2e331c;
        --olive-dark: #252e16;
        --terracotta-dark: #A84B2F;
        --warm-bg: #FBF7F2;
    }

    .hero-section {
        position: relative;
        background-image:
            linear-gradient(135deg, rgba(31, 37, 20, 0.82), rgba(87, 38, 21, 0.72)),
            url('https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1600&q=80');
        background-size: cover;
        background-position: bottom;
        background-repeat: no-repeat;
        color: #fff;
        padding: 90px 0;
        margin-bottom: 40px;
    }

    .hero-section .container {
        position: relative;
        z-index: 1;
    }

    .hero-section h1,
    .hero-section p {
        text-shadow: 0 2px 12px rgba(0, 0, 0, 0.25);
    }

    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(85, 107, 47, 0.12);
        overflow: hidden;
    }

    .card-header {
        background: linear-gradient(135deg, var(--olive-dark), var(--secondary-color)) !important;
        border: none;
        padding: 20px 25px;
    }

    .form-control, .form-select {
        border: 2px solid #e7ddd2;
        border-radius: 10px;
        padding: 12px 15px;
        transition: all 0.3s ease;
        background-color: #fff;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(198, 93, 59, 0.14);
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary-color), var(--terracotta-dark));
        border: none;
        border-radius: 10px;
        padding: 15px 40px;
        font-weight: 600;
        font-size: 1.1rem;
        transition: all 0.3s ease;
    }

    .btn-primary:hover, .btn-primary:focus {
        background: linear-gradient(135deg, var(--terracotta-dark), var(--primary-color));
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(198, 93, 59, 0.28);
    }

    .option-card {
        cursor: pointer;
        border: 3px solid transparent !important;
        border-radius: 15px !important;
        transition: all 0.3s ease;
        background-color: #fff;
    }

    .option-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(111, 123, 59, 0.18);
    }

    .option-card.selected {
        border-color: var(--primary-color) !important;
        background-color: #FFF6F1;
    }

    .price-tag {
        font-size: 3rem;
        font-weight: 800;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .schedule-badge {
        background: linear-gradient(135deg, var(--secondary-color), var(--olive-dark));
        color: #fff;
    }

    .subject-checkbox .form-check-input:checked + label {
        background: linear-gradient(135deg, var(--secondary-color), var(--olive-dark));
        color: white;
        border-color: var(--secondary-color);
    }

    .form-check-input:checked {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
    }

    .gender-radio .form-check-input:checked + label {
        background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
        color: white;
        border-color: transparent;
    }

    .text-success {
        color: var(--secondary-color) !important;
    }

    a {
        color: var(--terracotta-dark);
    }

    a:hover {
        color: var(--primary-color);
    }
    
    .alert-success {
        border-radius: 10px;
        border: none;
    }
    
    .step-indicator {
        background: white;
        border-radius: 50px;
        padding: 15px 30px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }
    
    .step-number {
        width: 35px;
        height: 35px;
    }
    
   /* Loading Button Styles */
    .btn-loading {
        pointer-events: none;
        opacity: 0.8;
        position: relative;
    }
    
    .btn-loading .btn-text {
        visibility: hidden;
    }
    
    .btn-loading::after {
        content: "";
        position: absolute;
        width: 20px;
        height: 20px;
        top: 50%;
        left: 50%;
        margin-left: -10px;
        margin-top: -10px;
        border: 3px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        border-top-color: white;
        animation: spin 1s ease-in-out infinite;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    .spinner-icon {
        display: none;
    }
    
    .btn-loading .spinner-icon {
        display: inline-block;
    }

</style>
@endsection

@section('content')
<div class="hero-section">
    <div class="container text-center">
        <h1 class="display-4 mb-3 fw-bold">Enroll Your Child Today</h1>
        <p class="lead">Join our tuition program and watch your child excel academically</p>
    </div>
</div>

<div class="container py-5">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <form action="{{ route('tuition.enroll') }}" method="POST" id="enrollmentForm">
        @csrf
        
        <!-- Student Information -->
        <div class="card mb-4">
            <div class="card-header text-white">
                <h4 class="mb-0"><i class="fas fa-user-graduate me-2"></i>Student Information</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="child_name" class="form-label fw-semibold">Child's Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('child_name') is-invalid @else @enderror" 
                               id="child_name" name="child_name" value="{{ old('child_name') }}" placeholder="Enter full name" required>
                        @error('child_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="date_of_birth" class="form-label fw-semibold">Date of Birth <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('date_of_birth') is-invalid @else @enderror" 
                               id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}" required>
                        @error('date_of_birth')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Gender <span class="text-danger">*</span></label>
                        <div class="d-flex gap-3 gender-radio">
                            <div class="form-check">
                                <input type="radio" class="form-check-input" name="gender" id="gender_male" value="male" 
                                       {{ old('gender') == 'male' ? 'checked' : '' }} required>
                                <label class="form-check-label py-2 px-4 rounded border" for="gender_male">
                                    <i class="fas fa-mars me-2"></i>Male
                                </label>
                            </div>
                            <div class="form-check">
                                <input type="radio" class="form-check-input" name="gender" id="gender_female" value="female" 
                                       {{ old('gender') == 'female' ? 'checked' : '' }} required>
                                <label class="form-check-label py-2 px-4 rounded border" for="gender_female">
                                    <i class="fas fa-venus me-2"></i>Female
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="class_level" class="form-label fw-semibold">Class/Level <span class="text-danger">*</span></label>
                        <select class="form-select @error('class_level') is-invalid @else @enderror" 
                                id="class_level" name="class_level" required>
                            <option value="">Select Class Level</option>
                            <optgroup label="Primary School">
                                <option value="Primary 1" {{ old('class_level') == 'Primary 1' ? 'selected' : '' }}>Primary 1</option>
                                <option value="Primary 2" {{ old('class_level') == 'Primary 2' ? 'selected' : '' }}>Primary 2</option>
                                <option value="Primary 3" {{ old('class_level') == 'Primary 3' ? 'selected' : '' }}>Primary 3</option>
                                <option value="Primary 4" {{ old('class_level') == 'Primary 4' ? 'selected' : '' }}>Primary 4</option>
                                <option value="Primary 5" {{ old('class_level') == 'Primary 5' ? 'selected' : '' }}>Primary 5</option>
                                <option value="Primary 6" {{ old('class_level') == 'Primary 6' ? 'selected' : '' }}>Primary 6</option>
                            </optgroup>
                            <optgroup label="Junior High School">
                                <option value="JHS 1" {{ old('class_level') == 'JHS 1' ? 'selected' : '' }}>JHS 1</option>
                                <option value="JHS 2" {{ old('class_level') == 'JHS 2' ? 'selected' : '' }}>JHS 2</option>
                                <option value="JHS 3" {{ old('class_level') == 'JHS 3' ? 'selected' : '' }}>JHS 3</option>
                            </optgroup>
                            <optgroup label="Senior High School">
                                <option value="SHS 1" {{ old('class_level') == 'SHS 1' ? 'selected' : '' }}>SHS 1</option>
                                <option value="SHS 2" {{ old('class_level') == 'SHS 2' ? 'selected' : '' }}>SHS 2</option>
                                <option value="SHS 3" {{ old('class_level') == 'SHS 3' ? 'selected' : '' }}>SHS 3</option>
                            </optgroup>
                        </select>
                        @error('class_level')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Parent/Guardian Information -->
        <div class="card mb-4">
            <div class="card-header text-white">
                <h4 class="mb-0"><i class="fas fa-user me-2"></i>Parent/Guardian Information</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="parent_guardian" class="form-label fw-semibold">Parent/Guardian Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('parent_guardian') is-invalid @else @enderror" 
                               id="parent_guardian" name="parent_guardian" value="{{ old('parent_guardian') }}" placeholder="Enter parent/guardian name" required>
                        @error('parent_guardian')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="phone_number" class="form-label fw-semibold">Phone Number <span class="text-danger">*</span></label>
                        <input type="tel" class="form-control @error('phone_number') is-invalid @else @enderror" 
                               id="phone_number" name="phone_number" value="{{ old('phone_number') }}" placeholder="+233 123 456 789" required>
                        @error('phone_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label for="location" class="form-label fw-semibold">Location/Address <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('location') is-invalid @else @enderror" 
                               id="location" name="location" value="{{ old('location') }}" placeholder="Enter full address" required>
                        @error('location')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Subjects Selection -->
        <div class="card mb-4">
            <div class="card-header text-white">
                <h4 class="mb-0"><i class="fas fa-book me-2"></i>Select Subjects</h4>
            </div>
            <div class="card-body">
                <p class="text-muted mb-3">Select the subjects your child needs help with. Social Studies is optional.</p>
                <div class="subject-checkbox d-flex flex-wrap gap-3">
                    <div class="form-check">
                        <input type="checkbox" id="subject_english" name="subjects[]" value="English Language" 
                               {{ in_array('English Language', old('subjects', [])) ? 'checked' : '' }}>
                        <label for="subject_english" class="py-2 px-4 rounded border">English Language</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" id="subject_science" name="subjects[]" value="Science" 
                               {{ in_array('Science', old('subjects', [])) ? 'checked' : '' }}>
                        <label for="subject_science" class="py-2 px-4 rounded border">Science</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" id="subject_maths" name="subjects[]" value="Mathematics" 
                               {{ in_array('Mathematics', old('subjects', [])) ? 'checked' : '' }}>
                        <label for="subject_maths" class="py-2 px-4 rounded border">Mathematics</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" id="subject_social" name="subjects[]" value="Social Studies" 
                               {{ in_array('Social Studies', old('subjects', [])) ? 'checked' : '' }}>
                        <label for="subject_social" class="py-2 px-4 rounded border">Social Studies (Optional)</label>
                    </div>
                </div>
                @error('subjects')
                <div class="text-danger mt-2">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Payment Options -->
        <div class="card mb-4">
            <div class="card-header text-white">
                <h4 class="mb-0"><i class="fas fa-credit-card me-2"></i>Choose Your Payment Plan</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Option 1 -->
                    <div class="col-md-6 mb-3">
                        <div class="card option-card h-100" onclick="selectOption('option1')" id="option1-card">
                            <div class="card-body text-center">
                                <h5 class="card-title fw-bold">Basic Coverage</h5>
                                <div class="price-tag">GHS 1,000</div>
                                <p class="text-muted">per month</p>
                                <hr>
                                <h6 class="fw-bold">Includes:</h6>
                                <ul class="list-unstyled text-start mx-auto" style="max-width: 200px;">
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>English Language</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Science</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Mathematics</li>
                                </ul>
                                <hr>
                                <h6 class="fw-bold">Schedule:</h6>
                                <div class="mb-2">
                                    <span class="schedule-badge py-1 px-3 rounded-pill"><i class="fas fa-calendar-alt me-1"></i> Saturday</span>
                                </div>
                                <p class="small mb-1">English,Science: 4:00 PM - 6:00 PM</p>

                                <div class="mb-2">
                                    <span class="schedule-badge py-1 px-3 rounded-pill"><i class="fas fa-calendar-alt me-1"></i> Sunday</span>
                                </div>
                                <p class="small mb-1">Mathematics: 4:00 PM - 6:00 PM</p>
                                <div class="form-check mt-3">
                                    <input class="form-check-input" type="radio" name="payment_option" 
                                           id="payment_option1" value="option1" 
                                           {{ old('payment_option') == 'option1' ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold" for="payment_option2">
                                        Monthly Assessment Fee GHS100.00
                                    </label>
                                    <label class="form-check-label fw-bold" for="payment_option1">
                                        Select This Plan
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Option 2 -->
                    <div class="col-md-6 mb-3">
                        <div class="card option-card h-100" onclick="selectOption('option2')" id="option2-card">
                            <div class="card-body text-center">
                                <h5 class="card-title fw-bold">Full Coverage</h5>
                                <div class="price-tag">GHS 1,500</div>
                                <p class="text-muted">per month</p>
                                <hr>
                                <h6 class="fw-bold">Includes:</h6>
                                <ul class="list-unstyled text-start mx-auto" style="max-width: 200px;">
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>English Language</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Science</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Mathematics</li>
                                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Social Studies</li>
                                </ul>
                                <hr>
                                <h6 class="fw-bold">Schedule:</h6>
                                <div class="mb-2">
                                    <span class="schedule-badge py-1 px-3 rounded-pill"><i class="fas fa-calendar-alt me-1"></i> Wednesday</span>
                                </div>
                                 <p class="small mb-1">5:00 PM - 7:00 PM</p>
                                <div class="mb-2">
                                    <span class="schedule-badge py-1 px-3 rounded-pill"><i class="fas fa-calendar-alt me-1"></i> Saturday</span>
                                </div>
                                <p class="small mb-1">English: 10:00 AM - 12:00 PM</p>
                                <p class="small mb-1">Mathematics: 11:00 AM - 12:00 PM</p>
                                <p class="small text-muted mb-1">* All subjects included</p>
                                <p class="small text-muted">* Monthly assessments included</p>
                                <div class="form-check mt-3">
                                    <input class="form-check-input" type="radio" name="payment_option" 
                                           id="payment_option2" value="option2" 
                                           {{ old('payment_option') == 'option2' ? 'checked' : '' }}>
                                   
                                    <label class="form-check-label fw-bold" for="payment_option2">
                                        Monthly Assessment Fee GHS100.00
                                    </label>
                                    <label class="form-check-label fw-bold" for="payment_option2">
                                        Select This Plan
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @error('payment_option')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Terms and Conditions -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input @error('terms_and_conditions') is-invalid @else @enderror" 
                           id="terms_and_conditions" name="terms_and_conditions" value="1" required>
                    <label class="form-check-label" for="terms_and_conditions">
                        I agree to the <a href="{{ route('tuition.terms') }}" target="_blank" class="text-decoration-none">Terms and Conditions</a> 
                        and privacy policy. I understand that payment is non-refundable once made.
                        <span class="text-danger">*</span>
                    </label>
                    @error('terms_and_conditions')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="text-center mb-5">
             <button type="submit" class="btn btn-primary btn-lg px-5" id="submitBtn">
                <i class="fas fa-paper-plane me-2"></i>
                <span class="btn-text">Submit Enrollment</span>
                <i class="fas fa-spinner fa-spin spinner-icon ms-2"></i>
            </button>
        </div>
    </form>
</div>

<script>
function selectOption(option) {
    document.getElementById('payment_' + option).checked = true;
    
    document.querySelectorAll('.option-card').forEach(card => {
        card.classList.remove('selected');
    });
    
    document.getElementById(option + '-card').classList.add('selected');
}

document.addEventListener('DOMContentLoaded', function() {
    const selectedOption = document.querySelector('input[name="payment_option"]:checked');
    if (selectedOption) {
        selectOption(selectedOption.value);
    }
    
    // Handle form submission with loading indicator
    const form = document.getElementById('enrollmentForm');
    const submitBtn = document.getElementById('submitBtn');
    
    form.addEventListener('submit', function() {
        // Add loading class to button
        submitBtn.classList.add('btn-loading');
        
        // Change button text to indicate processing
        const btnText = submitBtn.querySelector('.btn-text');
        btnText.textContent = 'Processing...';
        
        // Disable the button to prevent double submission
        submitBtn.disabled = true;
        
        // Re-enable after 10 seconds as fallback (in case of network issues)
        setTimeout(function() {
            submitBtn.classList.remove('btn-loading');
            btnText.textContent = 'Submit Enrollment';
            submitBtn.disabled = false;
        }, 10000);
    });
});
</script>
@endsection
