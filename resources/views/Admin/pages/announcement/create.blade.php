{{-- @extends('admin.layouts.admin')
@section('content')
    <div class="container">
        <div class="p-2 mt-3">
            <h4 class="m-0 fw-bold">Create announcement </h4>
            <form action="" method="GET">
                @csrf
                <div class="row mt-4">
                    <div class="col-md-5">
                        <div class="mb-3">
                            <label for="type" class="form-label">Type</label>
                            <select style="font-size:12px;" name="type" id="type" class="form-select" required>
                                <option value=""></option>
                                <option value="promo">On Sale</option>
                                <option value="new_product">New Product</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-7">

                        <div  id="new-product-table">
                            @include('admin.pages.announcement.includes.newProduct')
                        </div>
                    </div>
                    
                </div>
            </form>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const typeSelect = document.getElementById('type');
            const newProductTable = document.getElementById('new-product-table');
            const productCards = document.querySelectorAll('.product-card');
    
            function toggleProductSection() {
                const selectedType = typeSelect.value;
    
                // Show or hide product container
                if (selectedType === 'new_product' || selectedType === 'promo') {
                    newProductTable.style.display = 'block';
                } else {
                    newProductTable.style.display = 'none';
                }
    
                // Filter cards
                productCards.forEach(card => {
                    const type = card.getAttribute('data-type');
                    if (selectedType === '' || selectedType === type) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            }
    
            toggleProductSection();
            typeSelect.addEventListener('change', toggleProductSection);
        });
    </script>
    
    
    
@endsection --}}