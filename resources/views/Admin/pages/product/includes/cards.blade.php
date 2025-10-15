<div class="d-flex justify-content-between align-items-center p-2 mt-3">
    <h4 class="fw-bold m-0">Product Management</h4>
    <div>           
        <a href="{{ route('admin.product.create') }}" class="btn btn-primary">
            <i class="fa fa-plus me-2"></i> <span>Add new product</span>
        </a>
    </div>
</div>
<div>
    <div class="row p-2">
        @foreach ($cards as $card)
            <div class="col-6 col-md-3 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title {{ $card['color'] }}">
                            <i class="{{ $card['icon']}}"></i>
                            <span>{{ $card['title'] }}</span>
                        </h5>
                        <p class="card-text form-text">Total ({{ $card['value'] }}  <small class="text-muted">{{ $card['type'] }}</small>)</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>