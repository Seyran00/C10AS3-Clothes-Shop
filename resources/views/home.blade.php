@extends('layouts.app')

@section('content')
<style>
    .product-img {
        height: 220px !important;
        object-fit: contain !important;
        background-color: #f8f9fa;
        padding: 10px;
    }
    .product-title {
        height: 24px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
</style>

<div class="container py-4">
    <div class="card filter-card p-3 mb-4">
        <form action="{{ route('home') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1"><i class="bi bi-grid me-1"></i>{{ __('app.Categories') }}</label>
                <select name="category" class="form-select form-select-sm border-light-subtle">
                    <option value="">{{ __('app.All Categories') }}</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ __($cat->name) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small text-muted mb-1"><i class="bi bi-tags me-1"></i>{{ __('app.Brands') }}</label>
                <select name="brand" class="form-select form-select-sm border-light-subtle">
                    <option value="">{{ __('app.All Brands') }}</option>
                    @foreach($brands as $b)
                        <option value="{{ $b }}" {{ request('brand') == $b ? 'selected' : '' }}>{{ $b }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small text-muted mb-1"><i class="bi bi-cash-stack me-1"></i>{{ __('app.Price') }}</label>
                <div class="d-flex gap-2">
                    <input type="number" name="min_price" class="form-control form-control-sm" placeholder="{{ __('app.Min') }}" value="{{ request('min_price') }}">
                    <input type="number" name="max_price" class="form-control form-control-sm" placeholder="{{ __('app.Max') }}" value="{{ request('max_price') }}">
                </div>
            </div>
            <div class="col-md-2">
                <button class="btn btn-dark btn-sm btn-custom w-100"><i class="bi bi-search me-1"></i>{{ __('app.Search') }}</button>
            </div>
        </form>
    </div>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3">
        @forelse($products as $product)
            <div class="col">
                <div class="card h-100 product-card shadow-sm border-0">
                    <a href="{{ route('product.show', $product->id) }}">
                        <img src="{{ asset($product->image) }}" class="card-img-top product-img" alt="{{ $product->name }}" onerror="this.src='https://via.placeholder.com/400x290?text=Eşik+Suraty'">
                    </a>
                    
                    <div class="card-body d-flex flex-column justify-content-between p-3">
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="badge bg-secondary opacity-75">{{ $product->brand }}</span>
                            </div>
                            
                            <h6 class="card-title fw-bold mb-2 product-title">
                                <a href="{{ route('product.show', $product->id) }}" class="text-decoration-none text-dark" title="{{ $product->name }}">
                                    {{ $product->name }}
                                </a>
                            </h6>
                            
                            <p class="price-text fw-bold mb-3 text-dark">{{ $product->price }} <small class="fs-6 text-muted">TMT</small></p>
                        </div>
                        <button type="button" class="btn btn-dark btn-sm w-100" data-bs-toggle="modal" data-bs-target="#sizeModal{{ $product->id }}">
                            <i class="bi bi-bag-plus me-1"></i> {{ __('app.Add to Cart') }}
                        </button>
                        <div class="modal fade" id="sizeModal{{ $product->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content text-dark">
                                    <div class="modal-header border-0 pb-0">
                                        <h5 class="modal-title fw-bold">{{ $product->name }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-body text-start">
                                            <p class="text-muted small mb-2 fw-bold">{{ __('app.Select Size:') }}</p>
                                            <div class="d-flex gap-2 flex-wrap mb-3">
                                                @foreach(['S', 'M', 'L', 'XL', 'XXL'] as $size)
                                                    <input type="radio" class="btn-check" name="size" id="size_{{ $product->id }}_{{ $size }}" value="{{ $size }}" {{ $loop->first ? 'checked' : '' }} required>
                                                    <label class="btn btn-outline-dark btn-sm fw-bold px-3" for="size_{{ $product->id }}_{{ $size }}">
                                                        {{ $size }}
                                                    </label>
                                                @endforeach
                                            </div>
                                            <p class="text-muted small mb-2 fw-bold">{{ __('app.Quantity:') }}</p>
                                            <div class="input-group input-group-sm" style="max-width: 130px;">
                                                <input type="number" name="quantity" class="form-control text-center fw-bold" value="1" min="1" max="10" required>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0">
                                            <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">{{ __('app.Cancel') }}</button>
                                            <button type="submit" class="btn btn-warning btn-sm fw-bold">
                                                <i class="bi bi-cart-plus me-1"></i> {{ __('app.Add to Cart') }}
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 p-5 text-center shadow-sm">
                    <i class="bi bi-inbox text-muted display-4"></i>
                    <p class="text-muted mt-2">{{ __('app.No products found.') }}</p>
                </div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $products->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection