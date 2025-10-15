<div class="p-2 mt-3">
    <div><h4 class="fw-bold m-0">Customer Management</h4></div>
</div>
<div>
    <div class="row p-2">
        @foreach ($cards as $card)
            <div class="col-6 col-md-3 mb-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title {{ $card['color'] }}">
                            <i class="{{ $card['icon'] }}"></i>
                            <span>{{ $card['title'] }}</span>
                        </h5>
                        <p class="card-text form-text">
                            Total: {{ $card['value'] }}  
                            <small class="text-muted">{{ $card['type'] }}</small>
                        </p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
