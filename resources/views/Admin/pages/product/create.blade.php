@extends('admin.layouts.admin')
@section('content')
@include('components.AdminLoader')
<div class="mt-2 mb-2">
    <a href="{{ url()->previous() }}" class="text-decoration-none small text-muted">
        <i class="fas fa-arrow-left me-1"></i> Back
    </a>
</div>
<div class="p-2 create">
    @if (session('success_redirect'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({icon: 'success',title: 'Success',
                    text: {!! json_encode(session('success_redirect')) !!}, confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "{{ route('admin.product.index') }}";
                    }
                });
            });
        </script>
    @endif
    @include('admin.pages.product.form.create-product')
</div>
@endsection