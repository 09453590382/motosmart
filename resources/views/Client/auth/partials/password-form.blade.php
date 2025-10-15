<form method="POST" action="{{ route('auth.customer.register.submit') }}">
    @csrf
    <h4 class="mb-4">Create Password</h4>
    <div class="mb-3">
        <label class="form-label"><i class="fas fa-lock-open me-2"></i>Password</label>
        <input type="password" name="password" placeholder="Enter your password"
               class="form-control @error('password') is-invalid @enderror">
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label"><i class="fas fa-lock me-2"></i>Confirm Password</label>
        <input type="password" name="password_confirmation" placeholder="Confirm your password"
               class="form-control @error('password_confirmation') is-invalid @enderror">
        @error('password_confirmation')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <button type="submit" class="btn btn-success w-100 text-center" id="authbtn">
        <span id="authtext">Finish Registration</span>
        <span id="authSpinner" class="spinner-border spinner-border-sm ms-2 d-none" role="status" aria-hidden="true"></span>
    </button>    
</form>
