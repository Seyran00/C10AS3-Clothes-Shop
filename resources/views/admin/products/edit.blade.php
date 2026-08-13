@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width: 600px;">
    <div class="card shadow-sm border-0 p-4">
        <h4 class="fw-bold mb-3">{{ __('app.Edit Product') }}</h4>
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label small text-muted">{{ __('app.Name') }}</label>
                <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label small text-muted">{{ __('app.Brands') }}</label>
                <input type="text" name="brand" class="form-control" value="{{ $product->brand }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label small text-muted">{{ __('app.Price') }} (TMT)</label>
                <input type="number" step="0.01" name="price" class="form-control" value="{{ $product->price }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label small text-muted">{{ __('app.Image') }}</label>
                <input type="file" name="image" class="form-control">
            </div>
            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-light btn-sm">{{ __('app.Cancel') }}</a>
                <button type="submit" class="btn btn-warning btn-sm fw-bold">{{ __('app.Update Product') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection