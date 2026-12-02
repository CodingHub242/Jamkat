@extends('dashboard.layout')

@section('title', 'Our Services')
@section('page-title', 'Services')

@section('content')
    @foreach(['repair' => 'Repairs', 'installation' => 'Installations', 'diagnosis' => 'Diagnostics', 'training' => 'Training', 'maintenance' => 'Maintenance'] as $type => $label)
        @if($services->has($type))
            <div class="panel" style="margin-bottom: 24px;">
                <div class="panel-head">
                    <h3>{{ $label }}</h3>
                </div>
                
                <div class="cat-grid">
                    @foreach($services[$type] as $service)
                        <article class="card cat-card" data-tilt>
                            @if($service->thumbnail)
                                <img src="{{ asset($service->thumbnail) }}" alt="{{ $service->name }}" style="width:100%;height:120px;object-fit:cover;border-radius:8px;margin:-22px -24px 16px;">
                            @endif
                            <h3 style="font-size:16px;margin-bottom:6px;">{{ $service->name }}</h3>
                            <p class="muted" style="font-size:13px;margin-bottom:12px;">{{ $service->short_description }}</p>
                            
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
                                <span style="color:var(--orange);font-weight:700;font-size:18px;">GH₵ {{ number_format($service->price, 2) }}</span>
                                @if($service->duration)
                                    <span class="muted" style="font-size:12px;">{{ $service->duration }}</span>
                                @endif
                            </div>
                            
                            @if($service->requires_appointment)
                                <a href="{{ route('contact') }}?service={{ $service->slug }}" class="btn btn-primary btn-sm" style="width:100%;">Book Appointment</a>
                            @else
                                <a href="{{ route('shop') }}?service={{ $service->slug }}" class="btn btn-outline btn-sm" style="width:100%;color:var(--ink);border-color:var(--line);">View Details</a>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        @endif
    @endforeach
    
    @if($services->isEmpty())
        <div class="panel" style="text-align:center;padding:60px;">
            <p class="muted">No services available at the moment.</p>
        </div>
    @endif
@endsection