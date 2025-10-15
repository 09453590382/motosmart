{{-- <h5 class="fw-bold m-0">New Products</h5>
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3 mt-2">
    @foreach ($products as $product)
    @php
        $type = '';
        if ($product->condition === 'New') {
            $type = 'new_product';
        }

        // Optional promo condition
        if ($product->sale_price < $product->cost_price) {
            $type = 'promo';
        }

        // If neither, make type = 'all' to display by default
        if (!$type) {
            $type = 'all';
        }
    @endphp
    <div class="col product-card" data-type="{{ $type }}">
        <div class="card h-100 shadow-sm">
            <img src="{{ $product->image ? asset($product->image) : asset('images/placeholder.png') }}"
                 class="card-img-top"
                 style="height:150px; object-fit:cover;">
            <div class="card-body d-flex flex-column">
                <h6 class="card-title mb-2" style="font-size: 12px;">{{ $product->product_name }}</h6>
                <div class="mt-auto">
                    <p class="card-text fw-bold text-success mb-0">
                        ₱{{ number_format($product->sale_price, 2) }}</p>
                </div>
            </div>
        </div>
    </div>
@endforeach

</div> --}}
