<div class="d-flex justify-content-between align-items-center">
    <div>
        <h4 class="fw-bold mb-1 promo">Promos & Discounts Management</h4>
    </div>
    @if ($promo->isNotEmpty())
        <a href="{{ route('admin.promo.create') }}" class="btn btn-outline-primary shadow-sm">
            <i class="fa fa-plus me-1"></i> New Promo
        </a>
    @endif
</div>
<div>
    <div class="row mt-3">
        @foreach ($cards as $card)
            <div class="col-6 col-md-3 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title {{ $card['color'] }}">
                            <i class="{{ $card['icon'] }}"></i>
                            <span class="title">{{ $card['title'] }}</span>
                        </h5>
                        <p class="card-text form-text">Total ({{ $card['value'] }} <small class="text-muted">{{ $card['type'] }}</small>)</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>    
</div>