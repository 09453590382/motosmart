@extends('admin.layouts.admin')
@section('content')
@include('components.AdminLoader')
<script src="{{ asset('script/select.js') }}"></script>
<div class="p-3">
    <div class="mb-2">
        <a href="{{ url()->previous() }}" class="text-decoration-none small text-muted">
            <i class="fas fa-arrow-left me-1"></i> Back
        </a>
    </div>
    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({icon: 'success',title: 'Success',
                    text: {!! json_encode(session('success')) !!}, confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "{{ route('promo.index') }}";
                    }
                });
            });
        </script>
    @endif
    @include('admin.pages.promo.form.create-promo')
    @include('admin.pages.promo.includes.products-offcanvas')
</div>
@endsection