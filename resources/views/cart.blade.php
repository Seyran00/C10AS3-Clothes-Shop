@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h4 class="fw-bold mb-3"><i class="bi bi-cart-check me-2"></i>{{ __('app.Your Cart') }}</h4>

    @if(!empty($cart) && count($cart) > 0)
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card shadow-sm border-0 p-3">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>{{ __('app.Product') }}</th>
                                    <th>{{ __('app.Size') }}</th>
                                    <th>{{ __('app.Price') }}</th>
                                    <th>{{ __('app.Quantity') }}</th>
                                    <th>{{ __('app.Total') }}</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0; @endphp
                                @foreach($cart as $key => $item)
                                    @php $total += $item['price'] * $item['quantity']; @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                @if(isset($item['image']))
                                                    <img src="{{ asset($item['image']) }}" width="40" height="40" class="rounded object-fit-cover" onerror="this.src='https://via.placeholder.com/40'">
                                                @endif
                                                <span class="fw-bold small">{{ $item['name'] }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary fs-6">{{ $item['size'] ?? 'M' }}</span>
                                        </td>
                                        <td>{{ $item['price'] }} TMT</td>
                                        <td>{{ $item['quantity'] }}</td>
                                        <td class="fw-bold">{{ $item['price'] * $item['quantity'] }} TMT</td>
                                        <td>
                                            <form action="{{ route('cart.remove', $key) }}" method="POST">
                                                @csrf
                                                <button class="btn btn-sm btn-outline-danger border-0"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="text-end fw-bold fs-5 mt-2">
                        {{ __('app.Total:') }} <span class="text-primary">{{ $total }} TMT</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card shadow-sm border-0 p-3">
                    <h5 class="fw-bold mb-3">{{ __('app.Order Details') }}</h5>
                    <form action="{{ route('order.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small text-muted">{{ __('app.Name') }}</label>
                            <input type="text" name="name" class="form-control" value="{{ Auth::user()->name ?? '' }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">{{ __('app.Phone Number') }}</label>
                            <input type="text" name="phone" class="form-control" placeholder="+9936xxxxxxx" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">{{ __('app.Address') }}</label>
                            <textarea name="address" class="form-control" rows="2" required></textarea>
                        </div>
                        <button class="btn btn-success w-100 fw-bold"><i class="bi bi-check-circle me-1"></i>{{ __('app.Submit Order') }}</button>
                    </form>
                </div>
            </div>
        </div>
    @else
        <div class="card border-0 p-5 text-center shadow-sm">
            <i class="bi bi-cart-x text-muted display-4 mb-2"></i>
            <h5>{{ __('app.Your cart is empty!') }}</h5>
            <div class="mt-3">
                <a href="{{ route('home') }}" class="btn btn-dark btn-sm"><i class="bi bi-arrow-left me-1"></i>{{ __('app.Continue Shopping') }}</a>
            </div>
        </div>
    @endif
</div>
@endsection