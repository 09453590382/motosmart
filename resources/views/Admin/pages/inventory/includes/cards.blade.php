<div class="d-flex justify-content-between align-items-center p-2 mt-3">
    <div><h4 class="fw-bold m-0">Inventory Management</h4></div>
    <div>           
        <a href="{{ route('admin.product.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> <span>Add new product</span>
        </a>
    </div>
</div>
<div>
    <div class="row p-2 mb-3">
        @foreach ($cards as $card)
            <div class="col-6 col-md-3 mb-2">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title {{ $card['color'] }}"><i class="{{ $card['icon'] }}"></i>
                            <span>{{ $card['title'] }}</span></h5>
                        <p class="card-text form-text">
                            Total ({{ $card['value'] ?? 0}}  
                            <small class="text-muted">{{ $card['type'] }}</small>)
                        </p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
