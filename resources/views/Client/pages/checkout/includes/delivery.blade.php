<div class="my-3">
    <h4 class="fw-bold"><i class="fas fa-boxes me-2"></i>Delivery Type</h4>
    <div class="row g-2">
        <div class="col-6 col-md-6">
            <label class="w-100 delivery-option">
                <input type="radio" class="btn-check" name="delivery_type" id="pick_up"
                       value="pick-up" autocomplete="off">
                <div class="card option-card text-center p-3 h-100">
                    <i class="fas fa-store fa-2x mb-2"></i>
                    <h6 class="fw-semibold mb-1">Self Pick Up</h6>
                  
                    <small class="text-muted d-block mt-1">Collect from store</small>
                </div>
            </label>
        </div>
        <div class="col-6 col-md-6">
            <label class="w-100 delivery-option">
                <input type="radio" class="btn-check" name="delivery_type" id="delivery"
                       value="deliver" autocomplete="off">
                <div class="card option-card text-center p-3 h-100">
                    <i class="fas fa-truck fa-2x mb-2"></i>
                    <h6 class="fw-semibold mb-1">Delivery</h6>
                    <small class="text-muted d-block mt-1">Delivered to your address</small>
                </div>
            </label>
        </div>
    </div>
    <div class="card p-3 mt-3 d-none" id="deliveryFeeSection">
        <div class="d-flex justify-content-between align-items-center">
            <div>Delivery Fee</div>
            <input type="hidden" name="delivery_fee" value="{{ $shop->shipping_fee }}">
            <div class="text-danger fw-bold">₱{{ number_format($shop->shipping_fee, 2) }}</div>
        </div>
    </div>
    <div class="card p-3 mt-3 d-none" id="payLaterSection">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="pay_later" id="payLater">
            <label class="form-check-label fw-semibold" for="payLater">
                Pay Later
            </label>
        </div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const deliveryRadio = document.getElementById('delivery');
    const pickUpRadio = document.getElementById('pick_up');
    const deliveryFeeSection = document.getElementById('deliveryFeeSection');
    const payLaterSection = document.getElementById('payLaterSection');
    const payLaterCheckbox = document.getElementById('payLater');

    function toggleSections() {
        if (deliveryRadio.checked) {
            deliveryFeeSection.classList.remove('d-none');
            payLaterSection.classList.add('d-none');
            payLaterCheckbox.checked = false;
        } else if (pickUpRadio.checked) {
            deliveryFeeSection.classList.add('d-none');
            payLaterSection.classList.remove('d-none');
        }
    }
    deliveryRadio.addEventListener('change', toggleSections);
    pickUpRadio.addEventListener('change', toggleSections);

    toggleSections();
});
</script>
