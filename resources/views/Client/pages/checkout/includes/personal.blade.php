<div class="my-3">
    <h4 class="fw-bold"><i class="fas fa-user me-2"></i>Personal Info</h4>
    <div class="row g-2">
        <div class="col-6 col-md-6 mb-2">
            <label for="firstname" class="small fw-semibold">First Name</label>
            <input type="text" id="firstname" class="form-control" value="{{ Auth::user()->firstname }}" disabled>
        </div>
        <div class="col-6 col-md-6 mb-2">
            <label for="lastname" class="small fw-semibold">Last Name</label>
            <input type="text" id="lastname" class="form-control" value="{{ Auth::user()->lastname }}" disabled>
        </div>

        <div class="col-12 col-md-12 mb-2">
            <label for="email" class="small fw-semibold">Email Address</label>
            <input type="text" id="email" class="form-control" value="{{ Auth::user()->email }}" disabled>
        </div>
    </div>
</div>