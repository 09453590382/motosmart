<div class="p-2 mt-3">
   <div class="d-flex justify-content-between align-items-center mb-2">
        <h4 class="fw-bold m-0">Service Management</h4>
        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#createServiceModal">
            <i class="fas fa-plus me-2"></i>
            Add New Service
        </button>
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
                            <span class="title">{{ $card['title'] }}</span>
                        </h5>
                        <p class="card-text form-text">Total ({{ $card['value'] }}  <small class="text-muted">{{ $card['type'] }}</small>)</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
