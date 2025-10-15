@extends('client.layouts.client')
@section('content')
<div class="container mt-5">
    <div class="text-center mb-5">
        <h2 class="fw-bold mb-3">Shipping & Delivery</h2>
        @php
            $serviceAreas = $shops->pluck('service_area')->unique();
        @endphp
        @if($serviceAreas->contains('nationwide'))
            <p class="text-muted mb-1">
                We deliver across the Philippines. Orders can be placed from anywhere in the country.
            </p>
        @endif
        @if($serviceAreas->contains('province'))
            <p class="text-muted mb-1">
                Delivery is available within certain provinces only. Orders outside the province may not be eligible.
            </p>
        @endif
        @if($serviceAreas->contains('local'))
            <p class="text-muted mb-1">
                We support local buyers only. Orders can be delivered within specific barangays or nearby areas.
            </p>
        @endif
        <a href="{{ route('shop.product')}}" class="btn btn-success btn-lg mt-3">
            <i class="fas fa-shopping-bag me-2"></i> Shop Now
        </a>
    </div>    

    @if($shops->isEmpty())
        <div class="text-center py-5">
            <img src="{{ asset('images/empty.gif') }}" alt="No delivery" class="mb-3" style="width: 120px;">
            <p class="text-muted">No shops currently offer direct delivery.</p>
        </div>
    @else
        <div class="row g-4">
            @foreach($shops as $shop)
                <div class="col-12">
                    <div class="card h-100 shadow-sm border-0 rounded-4 hover-card p-4 d-flex flex-column justify-content-between">
                        <div class="mb-3">
                            <h5 class="fw-bold text-truncate mb-0" title="{{ $shop->shop_name }}">{{ $shop->shop_name }}</h5>
                        </div>
                        <p class="mb-2">
                            @if($shop->service_area == 'nationwide')
                                <i class="fas fa-globe-americas me-1 text-success"></i> Delivers nationwide. Customers anywhere in the Philippines can place orders.
                            @elseif($shop->service_area == 'province')
                                <i class="fas fa-users me-1"></i> Customers within 
                                <strong>Barangay {{ $shop->barangay ?? 'N/A' }}, {{ $shop->city ?? 'N/A' }}, {{ $shop->province ?? 'N/A' }}</strong> 
                                can place orders on this website.
                            @else
                                <i class="fas fa-users me-1"></i> Customers withinin 
                                <strong>Barangay {{ $shop->barangay ?? 'N/A' }}, {{ $shop->city ?? 'N/A' }}</strong> 
                                can place orders on this website.
                            @endif
                        </p>
                        <p class="text-muted d-flex align-items-center gap-1 mt-2">
                            <i class="fas fa-truck text-muted"></i>
                            Track your order directly in your shop account once shipped.
                        </p>
                        <p class="text-muted d-flex align-items-center gap-1">
                            <i class="fas fa-truck me-1"></i>
                            Shipping / Delivery Fee : ₱{{ number_format($shop->shipping_fee, 2) }}
                        </p>

                        @if(!empty($shop->estimated_delivery))
                            <span class="badge bg-light text-dark mt-2 border">
                                <i class="fas fa-clock me-1"></i> {{ $shop->estimated_delivery }}
                            </span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
