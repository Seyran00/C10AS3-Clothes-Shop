@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="mb-3">
        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">
            ← {{ __('app.Cancel') }}
        </a>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-3">
                <img src="{{ asset($product->image) }}" class="img-fluid rounded" alt="{{ $product->name }}" onerror="this.src='https://via.placeholder.com/400'">
            </div>
        </div>
        <div class="col-md-6">
            <h2 class="fw-bold mb-2">{{ $product->name }}</h2>
            <h3 class="fw-bold text-dark mb-4">{{ $product->price }} TMT</h3>
            <div class="mb-4">
                <label class="fw-bold d-block mb-2">{{ __('app.Size') }}:</label>
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-outline-dark btn-sm disabled">S</button>
                    <button type="button" class="btn btn-outline-dark btn-sm disabled">M</button>
                    <button type="button" class="btn btn-outline-dark btn-sm disabled">L</button>
                    <button type="button" class="btn btn-outline-dark btn-sm disabled">XL</button>
                </div>
            </div>
            @if($product->description)
                <div class="mb-4">
                    <h5 class="fw-bold">{{ __('app.About Product') }}:</h5>
                    <p class="text-muted">{{ $product->description }}</p>
                </div>
            @endif
            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf
                <div class="row g-2 mb-3" style="max-width: 320px;">
                    <div class="col-6">
                        <label for="size" class="form-label fw-bold small">{{ __('app.Select Size:') }}</label>
                        <select name="size" id="size" class="form-select form-select-sm" required>
                            <option value="S">S</option>
                            <option value="M">M</option>
                            <option value="L">L</option>
                            <option value="XL">XL</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label for="quantity" class="form-label fw-bold small">{{ __('app.Quantity') }}:</label>
                        <input type="number" name="quantity" id="quantity" class="form-control form-control-sm" value="1" min="1" max="10" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-dark w-100 py-2 fw-bold" style="max-width: 320px;">
                    <i class="bi bi-bag-plus me-2"></i>{{ __('app.Add to Cart') }}
                </button>
            </form>
        </div>
    </div>
</div>
@endsection