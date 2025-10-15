<div class="col-md-4">
    <div class="card" style="height: 480px;">
        <div class="card-body" style="max-height: 340px; overflow-y: auto;">
            @if(empty($cart))
                <div class="text-center my-5">
                    <img src="{{ asset('images/empty.gif') }}" alt="No Products" style="width: 150px;">
                    <div class="text-center text-muted">No items in cart</div>
                </div>
            @else
                @foreach($cart as $id => $item)
                    @php
                        $lineTotal = $item['price'] * $item['quantity'];
                        $subtotal = ($subtotal ?? 0) + $lineTotal;
                    @endphp
                   <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="fw-bold" style="font-size:14px;">{{ $item['name'] }}</div>
                                <form method="POST" action="{{ route('point_of_sale.cart.remove', $id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-1">
                                <small class="text-danger fw-bold">₱ {{ number_format($item['price'], 2) }}</small>
                                <small>QTY: {{ $item['quantity'] }}</small>
                            </div>
                        </div>
                    </div>                
                @endforeach
            </div>
                @if(!empty($cart))
                    <div class="px-3 py-2 border-top">
                        <div class="d-flex justify-content-between fw-bold fs-5 mt-2">
                            <span>Total:</span>
                            <span class="text-success">₱{{ number_format($subtotal,2) }}</span>
                        </div>
                    </div>
                @endif
                <div class="card-footer text-end">
                    <button type="button" class="btn btn-outline-success w-100" data-bs-toggle="modal" data-bs-target="#checkoutModal">
                        <i class="fas fa-check"></i> Checkout
                    </button>
                    @include('admin.pages.pos.create-sale')
                </div>
            @endif
    </div>
</div>
