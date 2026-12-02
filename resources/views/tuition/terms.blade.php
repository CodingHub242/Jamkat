@extends('tuition.layout')

@section('title', 'Terms and Conditions')

@section('content')
<div class="hero-section">
    <div class="container text-center">
        <h1 class="display-4 mb-3">Terms and Conditions</h1>
        <p class="lead">Please read our terms and conditions carefully</p>
    </div>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title mb-4">Focus Home Based Extra Tuition - Terms and Conditions</h3>
                    
                    <h5>1. Enrollment and Registration</h5>
                    <p class="text-muted">All students must complete the enrollment form with accurate information. Parents/guardians are responsible for providing correct details including the student's date of birth, class level, and contact information.</p>
                    
                    <h5>2. Payment Terms</h5>
                    <p class="text-muted">
                    <ul class="text-muted">
                        <li>Payment is due upon enrollment.</li>
                        <li>Two payment options available:
                            <ul>
                                <li><strong>Basic Coverage (GHS 1,000):</strong> Includes English Language and Mathematics only</li>
                                <li><li><strong>Full Coverage (GHS 1,500):</strong> Includes all subjects (English Language, Science, Mathematics, Social Studies)</li>
                            </ul>
                        </li>
                        <li>Payment is non-refundable once classes have commenced.</li>
                        <li>Partial payments will be recorded but student status remains pending until full payment is received.</li>
                    </ul>
                    </p>
                    
                    <h5>3. Class Schedule</h5>
                    <p class="text-muted">
                    <ul class="text-muted">
                        <li><strong>Option 1 (Basic):</strong>
                            <ul>
                                <li>Saturday: English Language (4:00 PM - 6:00 PM)</li>
                                <li>Sunday: Mathematics (4:00 PM - 6:00 PM)</li>
                            </ul>
                        </li>
                        <li><strong>Option 2 (Full):</strong>
                            <ul>
                                <li>Wednesday: English Language & Mathematics (5:00 PM - 7:00 PM)</li>
                                <li>All subjects included based on schedule</li>
                                <li>Saturday: English Language & Mathematics (10:00 AM - 12:00 PM)</li>
                                <li>All subjects included based on schedule</li>
                            </ul>
                        </li>
                    </ul>
                    </p>
                    
                    <h5>4. Attendance</h5>
                    <p class="text-muted">Students are expected to attend all scheduled classes. Regular attendance is crucial for academic progress. Parents will be notified if a student is frequently absent.</p>
                    
                    <h5>5. Assessments</h5>
                    <p class="text-muted">
                    <ul class="text-muted">
                        <li>Monthly assessments will be conducted for all enrolled students.</li>
                        <li>Assessment results will be shared with parents/guardians.</li>
                        <li>Progress reports will be provided at the end of each term.</li>
                    </ul>
                    </p>
                    
                    <h5>6. Assignments</h5>
                    <p class="text-muted">Assignments will be shared through the student portal. Students are expected to complete assignments on time. Late submissions may affect assessment scores.</p>
                    
                    <h5>7. Code of Conduct</h5>
                    <p class="text-muted">All students are expected to maintain good behavior and respect teachers and fellow students. Any misconduct may result in suspension or termination of enrollment.</p>
                    
                    <h5>8. Liability</h5>
                    <p class="text-muted">Focus Home Based Extra Tuition is not liable for any personal injury or property damage that may occur during classes. Parents are responsible for the safety of their children before and after class hours.</p>
                    
                    <h5>9. Data Privacy</h5>
                    <p class="text-muted">Personal information collected during enrollment will be used for educational purposes only and will not be shared with third parties without consent.</p>
                    
                    <h5>10. Changes to Terms</h5>
                    <p class="text-muted">Focus Home Based Extra Tuition reserves the right to modify these terms and conditions at any time. Parents will be notified of any changes.</p>
                    
                    <hr>
                    
                    <div class="alert alert-info">
                        <h5><i class="fas fa-question-circle me-2"></i>Questions?</h5>
                        <p class="mb-0">If you have any questions about these terms and conditions, please contact us at:
                        <br><strong>Phone:</strong> +233 543 049 600
                        <br><strong>Email:</strong> joeansahjunior@gmail.com
                        <br><strong>Address:</strong> Accra, Ghana</p>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4 mb-5">
                <a href="{{ route('tuition.enrollment') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-arrow-left me-2"></i>Back to Enrollment
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
