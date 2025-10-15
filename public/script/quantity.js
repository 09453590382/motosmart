const qtyInput  = document.getElementById('quantity');
const qtyCart   = document.getElementById('quantity_cart');
const qtyBuy    = document.getElementById('quantity_buy');
const increase  = document.getElementById('increase');
const decrease  = document.getElementById('decrease');

function syncQty() {
    qtyCart.value = qtyInput.value;
    qtyBuy.value  = qtyInput.value;
}
syncQty();

qtyInput.addEventListener('input', syncQty);

increase.addEventListener('click', () => {
    qtyInput.value = parseInt(qtyInput.value) + 1;
    syncQty();
});

decrease.addEventListener('click', () => {
    if (parseInt(qtyInput.value) > 1) {
        qtyInput.value = parseInt(qtyInput.value) - 1;
        syncQty();
    }
});