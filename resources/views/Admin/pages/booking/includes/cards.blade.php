<div class="p-2 mt-3">
    <div><h4 class="fw-bold m-0">Service Summary</h4></div>
</div>
<div>
    <div class="row row-cols-2 row-cols-sm-2 row-cols-md-5 g-3 p-2">
        @foreach ($cards as $card)
            <div class="col">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title {{ $card['color'] }}">
                            <i class="{{ $card['icon'] }}"></i>
                            <span>{{ $card['title'] }}</span>
                        </h5>
                        <p class="card-text form-text">
                            Total ({{ $card['value'] }})
                        </p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
