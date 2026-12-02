@extends('tuition.layout')

@section('title', 'Complete Payment')

@section('content')
<div class="hero-section">
    <div class="container text-center">
        <h1 class="display-4 mb-3">Complete Your Payment</h1>
        <p class="lead">You're almost there! Complete payment to secure your child's spot.</p>
    </div>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0"><i class="fas fa-receipt me-2"></i>Payment Details</h4>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p><strong>Student Name:</strong></p>
                            <p class="text-muted">{{ $student->child_name }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Payment Reference:</strong></p>
                            <p class="text-muted">{{ $student->payment_reference }}</p>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p><strong>Selected Plan:</strong></p>
                            <p class="text-muted">
                                {{ $student->payment_option == 'option1' ? 'Basic Coverage (GHS 1,000)' : 'Full Coverage (GHS 1,500)' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Amount Due:</strong></p>
                            <p class="text-success fw-bold">GHS {{ number_format($amount, 2) }}</p>
                        </div>
                    </div>

                    <hr>

                    <form action="{{ route('tuition.process-payment') }}" method="POST">
                        @csrf
                        <input type="hidden" name="student_id" value="{{ $student->id }}">
                        <input type="hidden" name="amount" value="{{ $amount }}">
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Payment Method</label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="method" id="method_mobile" value="mobile_money" checked>
                                    <label class="form-check-label" for="method_mobile">
                                        <i class="fas fa-mobile-alt me-1"></i> Mobile Money
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="method" id="method_bank" value="bank_transfer">
                                    <label class="form-check-label" for="method_bank">
                                        <i class="fas fa-university me-1"></i> Bank Transfer
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="method" id="method_cash" value="cash">
                                    <label class="form-check-label" for="method_cash">
                                        <i class="fas fa-money-bill me-1"></i> Cash
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <h5><i class="fas fa-info-circle me-2"></i>Payment Instructions</h5>
                            <p class="mb-0">For Mobile Money: Send GHS {{ number_format($amount, 2) }} to <strong>+233 543 049 600</strong></p>
                            <p class="mb-0">Reference: <strong>{{ $student->payment_reference }}</strong></p>
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-success btn-lg px-5">
                                <i class="fas fa-check-circle me-2"></i>Confirm Payment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
