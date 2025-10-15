@foreach($methods as $method)
    <form method="POST" action="" enctype="multipart/form-data">
        @csrf
        <div class="d-flex align-items-center justify-content-between mb-2">
            <h6>{{ $method->name }}</h6>
            <div class="form-check form-switch">
                <input type="checkbox" class="form-check-input"
                    name="enabled"
                    {{ $method->enabled ? 'checked' : '' }}
                    onchange="this.form.submit()">
            </div>
        </div>
        @if($method->enabled)
            <div class="row g-2">
                <div class="col-md-6">
                    <label>Account Name</label>
                    <input type="text" name="account_name" value="{{ $method->account_name }}" class="form-control">
                </div>
                <div class="col-md-6">
                    <label>Account Number</label>
                    <input type="text" name="account_number" value="{{ $method->account_number }}" class="form-control">
                </div>
                @if($method->name === 'PayPal')
                    <div class="col-md-12">
                        <label>PayPal Email</label>
                        <input type="email" name="account_email" value="{{ $method->account_email }}" class="form-control">
                    </div>
                @endif
            </div>
            <button class="btn btn-sm btn-primary mt-3">Save {{ $method->name }}</button>
        @endif
    </form>
@endforeach
