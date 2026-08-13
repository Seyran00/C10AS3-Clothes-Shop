@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold"><i class="bi bi-speedometer2 me-2"></i>{{ __('app.Admin Dashboard') }}</h3>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary fw-bold btn-sm">
            <i class="bi bi-plus-lg me-1"></i> {{ __('app.Add New Product') }}
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <h4 class="fw-bold mt-4 mb-3"><i class="bi bi-box-seam me-2"></i>{{ __('app.Products List') }}</h4>
    <div class="card shadow-sm border-0 mb-5">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>{{ __('app.Products') }}</th>
                        <th>{{ __('app.Brands') }}</th>
                        <th>{{ __('app.Price') }}</th>
                        <th class="text-end">{{ __('app.Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ asset($product->image) }}" width="40" height="40" class="rounded object-fit-cover" onerror="this.src='https://via.placeholder.com/40'">
                                    <span class="fw-bold">{{ $product->name }}</span>
                                </div>
                            </td>
                            <td><span class="badge bg-secondary">{{ $product->brand }}</span></td>
                            <td>{{ $product->price }} TMT</td>
                            <td class="text-end">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-outline-warning me-1">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('{{ __('Are you sure?') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">{{ __('app.No products found.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <h4 class="fw-bold mb-3"><i class="bi bi-cart-check me-2"></i>{{ __('app.Received Orders') }}</h4>
    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>{{ __('app.Customer') }}</th>
                        <th>{{ __('app.Phone') }} / {{ __('app.Address') }}</th>
                        <th>{{ __('app.Items Ordered') }}</th>
                        <th>{{ __('app.Total Price') }}</th>
                        <th>{{ __('app.Date') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td><strong>#{{ $order->id }}</strong></td>
                            <td>
                                <div><strong>{{ $order->full_name ?? ($order->user->name ?? 'Guest') }}</strong></div>
                            </td>
                            <td>
                                <div><i class="bi bi-telephone me-1"></i>{{ $order->phone_number ?? '-' }}</div>
                                <small class="text-muted"><i class="bi bi-geo-alt me-1"></i>{{ $order->address ?? '-' }}</small>
                            </td>
                            <td>
                                <ul class="list-unstyled mb-0 small">
                                    @foreach($order->orderItems as $item)
                                        <li>• {{ $item->product->name ?? 'Product' }} ({{ $item->quantity }} {{ __('app.Quantity') }})</li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="fw-bold text-success">{{ $order->total_price }} TMT</td>
                            <td class="small text-muted">{{ $order->created_at->format('d.m.Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">{{ __('app.No orders received yet.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection