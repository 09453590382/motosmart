@extends('client.layouts.client')
@section('content')
<div class="container my-5">
    <div class="text-center mb-5">
        <h3 class="fw-bold mb-2">Payment Methods Supported</h3>
        <p class="text-muted mb-0">{{$shop->shop_name}} supports multiple payment options to make transactions easy, safe, and convenient.</p>
    </div>
    <div class="row g-4 justify-content-center">
        @if($shop->payment_cod)
            <div class="col-6 col-md-3 text-center">
                <div class="card border-0 shadow-sm p-2">
                    <img src="{{ asset('images/cod.png') }}" alt="Cash on Delivery" class="img-fluid" style="max-height:120px;">
                    <h6 class="fw-semibold mt-3">Cash on Delivery</h6>
                </div>
            </div>
        @endif
        @if($shop->payment_gcash)
            <div class="col-6 col-md-3 text-center">
                <div class="card border-0 shadow-sm p-2">
                    <img src="{{ asset('images/gcash.webp') }}" alt="GCash" class="img-fluid" style="max-height:120px;">
                    <h6 class="fw-semibold mt-3">GCash</h6>
                </div>
            </div>
        @endif
        @if($shop->payment_maya)
            <div class="col-6 col-md-3 text-center">
                <div class="card border-0 shadow-sm p-2">
                    <img src="{{ asset('images/maya.jpg') }}" alt="Maya" class="img-fluid" style="max-height:120px;">
                    <h6 class="fw-semibold mt-3">Maya</h6>
                </div>
            </div>
        @endif
    </div>
    <div class="mt-5 pt-4 border-top text-center">
        <p class="text-muted small mb-0">
            <i class="fas fa-info-circle me-1"></i> GCash and Maya payments are processed through <strong>PayMongo</strong>.
        </p>
    </div>
</div>
@endsection
