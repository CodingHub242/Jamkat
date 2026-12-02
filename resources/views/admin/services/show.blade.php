@extends('dashboard.layout')

@section('title', $service->name)
@section('page-title', $service->name)

@section('content')
    <div class="page-head">
        <div>
            <span class="eyebrow">Service</span>
            <h2>{{ $service->name }}</h2>
            <p class="muted">{{ $service->short_description ?? 'No description' }}</p>
        </div>
        <div style="display:flex;gap:12px;">
            <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('admin.services.index') }}" class="btn btn-outline" style="color:var(--ink);border-color:var(--line);">Back</a>
        </div>
    </div>

    <div class="dash-grid" style="grid-template-columns: 350px 1fr;">
        <div class="panel">
            <h3 style="margin:0 0 16px;">Images</h3>
            @if($service->thumbnail)
                <img src="{{ asset($service->thumbnail) }}" alt="{{ $service->name }}" style="width:100%;height:250px;object-fit:cover;border-radius:12px;margin-bottom:16px;">
            @endif
            @if($service->images && count($service->images))
                <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(100px,1fr));gap:8px;">
                    @foreach($service->images as $img)
                        <img src="{{ asset($img) }}" alt="" style="width:100%;height:100px;object-fit:cover;border-radius:8px;">
                    @endforeach
                </div>
            @endif
        </div>

        <div>
            <div class="panel" style="margin-bottom:16px;">
                <h3 style="margin:0 0 16px;">Details</h3>
                <dl style="font-size:13px;">
                    <dt class="muted">Slug</dt>
                    <dd style="margin:0 0 12px;font-weight:600;">{{ $service->slug }}</dd>
                    
                    <dt class="muted">Category</dt>
                    <dd style="margin:0 0 12px;">{{ $service->category->name ?? '—' }}</dd>
                    
                    <dt class="muted">Type</dt>
                    <dd style="margin:0 0 12px;">
                        <span class="badge badge-{{ badge_class($service->type) }}">{{ ucfirst($service->type) }}</span>
                    </dd>
                    
                    <dt class="muted">Duration</dt>
                    <dd style="margin:0 0 12px;">{{ $service->duration ?? '—' }}</dd>
                    
                    <dt class="muted">Requires Appointment</dt>
                    <dd style="margin:0 0 12px;">
                        <span class="badge badge-{{ $service->requires_appointment ? 'paid' : 'cancelled' }}" style="font-size:11px;">
                            {{ $service->requires_appointment ? 'Yes' : 'No' }}
                        </span>
                    </dd>
                    
                    <dt class="muted">Price</dt>
                    <dd style="margin:0 0 12px;font-weight:700;color:var(--orange);font-size:16px;">GH₵ {{ number_format($service->price, 2) }}</dd>
                    
                    <dt class="muted">Included Items</dt>
                    <dd style="margin:0 0 12px;">
                        @if($service->included_items && count($service->included_items))
                            <ul style="margin:0;padding-left:20px;">
                                @foreach($service->included_items as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        @else
                            —
                        @endif
                    </dd>
                    
                    <dt class="muted">Requirements</dt>
                    <dd style="margin:0 0 12px;">
                        @if($service->requirements && count($service->requirements))
                            <ul style="margin:0;padding-left:20px;">
                                @foreach($service->requirements as $req)
                                    <li>{{ $req }}</li>
                                @endforeach
                            </ul>
                        @else
                            —
                        @endif
                    </dd>
                    
                    <dt class="muted">Sort Order</dt>
                    <dd style="margin:0 0 12px;">{{ $service->sort_order }}</dd>
                    
                    <dt class="muted">Status</dt>
                    <dd style="margin:0 0 12px;">
                        <span class="badge badge-{{ $service->is_active ? 'paid' : 'cancelled' }}">
                            {{ $service->is_active ? 'Active' : 'Inactive' }}
                        </span>
                        @if($service->is_featured)
                            <span class="badge badge-paid" style="font-size:10px;margin-left:4px;">Featured</span>
                        @endif
                    </dd>
                    
                    <dt class="muted">Created</dt>
                    <dd style="margin:0;">{{ $service->created_at->format('M d, Y H:i') }}</dd>
                </dl>
            </div>

            <div class="panel" style="margin-bottom:16px;">
                <h3 style="margin:0 0 16px;">Recent Orders</h3>
                @if($service->orderItems->isEmpty())
                    <p class="muted" style="text-align:center;padding:20px;">No orders yet</p>
                @else
                    <div style="overflow-x:auto;">
                        <table class="dash-table">
                            <thead>
                                <tr><th>Order</th><th>Customer</th><th>Qty</th><th>Price</th><th>Date</th></tr>
                            </thead>
                            <tbody>
                                @foreach($service->orderItems->take(10) as $item)
                                    <tr>
                                        <td><strong>{{ $item->order->order_number }}</strong></td>
                                        <td class="muted">{{ $item->order->customer->name ?? 'N/A' }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>GH₵ {{ number_format($item->unit_price, 2) }}</td>
                                        <td class="muted">{{ $item->order->created_at->format('M d, Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection