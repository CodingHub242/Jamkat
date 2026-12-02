@extends('dashboard.layout')

@section('title', 'Enroll - ' . $course->title)
@section('page-title', 'Enroll in Course')

@section('content')
    <div class="panel" style="max-width:600px;margin:0 auto;">
        <div style="text-align:center;margin-bottom:24px;">
            @if($course->thumbnail)
                <img src="{{ asset($course->thumbnail) }}" alt="{{ $course->title }}" style="width:100%;max-width:400px;height:200px;object-fit:cover;border-radius:12px;margin-bottom:16px;">
            @endif
            <h2>{{ $course->title }}</h2>
            <p class="muted">{{ $course->description }}</p>
        </div>
        
        <div style="background:var(--paper);padding:24px;border-radius:12px;margin-bottom:24px;">
            <h3 style="margin:0 0 16px;">Course Details</h3>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                <div><strong>Level:</strong> {{ ucfirst($course->level) }}</div>
                <div><strong>Videos:</strong> {{ $course->video_count }}</div>
                <div><strong>Duration:</strong> {{ floor($course->total_duration/60) }} minutes</div>
                <div><strong>Price:</strong> <span style="color:var(--orange);font-weight:700;font-size:18px;">GH₵ {{ number_format($course->price, 2) }}</span></div>
            </div>
        </div>
        
        @if($course->learning_outcomes && count($course->learning_outcomes))
            <div style="margin-bottom:24px;">
                <h3 style="margin:0 0 12px;">What You'll Learn</h3>
                <ul style="margin:0;padding-left:20px;">
                    @foreach($course->learning_outcomes as $outcome)
                        <li style="margin-bottom:8px;">{{ $outcome }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form method="POST" action="{{ route('training.payment.process', $course) }}">
            @csrf
            <div style="margin-bottom:20px;">
                <label style="display:block;font-weight:700;margin-bottom:8px;">Payment Method</label>
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;">
                    <label style="border:2px solid var(--line);border-radius:12px;padding:16px;text-align:center;cursor:pointer;transition:.2s;" 
                           onclick="this.querySelector('input').checked=true; this.style.borderColor='var(--orange)';">
                        <input type="radio" name="payment_method" value="mobile_money" style="display:none;" checked>
                        <div style="font-weight:700;">Mobile Money</div>
                        <small class="muted">MTN, Vodafone, AirtelTigo</small>
                    </label>
                    <label style="border:2px solid var(--line);border-radius:12px;padding:16px;text-align:center;cursor:pointer;transition:.2s;"
                           onclick="this.querySelector('input').checked=true; this.style.borderColor='var(--orange)';">
                        <input type="radio" name="payment_method" value="card" style="display:none;">
                        <div style="font-weight:700;">Card</div>
                        <small class="muted">Visa, Mastercard</small>
                    </label>
                    <label style="border:2px solid var(--line);border-radius:12px;padding:16px;text-align:center;cursor:pointer;transition:.2s;"
                           onclick="this.querySelector('input').checked=true; this.style.borderColor='var(--orange)';">
                        <input type="radio" name="payment_method" value="bank_transfer" style="display:none;">
                        <div style="font-weight:700;">Bank Transfer</div>
                        <small class="muted">Direct deposit</small>
                    </label>
                </div>
            </div>
            
            <input type="hidden" name="amount" value="{{ $course->price }}">
            
            <button type="submit" class="btn btn-primary" style="width:100%;padding:16px;font-size:16px;">
                Pay GH₵ {{ number_format($course->price, 2) }}
            </button>
        </form>
        
        <p class="muted" style="text-align:center;margin-top:16px;font-size:13px;">
            By proceeding, you agree to our Terms of Service and Refund Policy.
        </p>
    </div>
@endsection