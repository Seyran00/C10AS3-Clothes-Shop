@extends('layouts.app')

@section('content')
<div class="container py-5 d-flex justify-content-center">
    <div class="card p-4 shadow-sm border-0 style="max-width: 400px; width: 100%;">
        <h3 class="fw-bold mb-3">Login</h3>
        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label text-muted small">Phone number</label>
                <input type="text" name="phone" class="form-control" placeholder="+99361234567" required>
            </div>
            <button type="submit" class="btn btn-success w-100 fw-semibold">Send code <i class="bi bi-send"></i></button>
        </form>
    </div>
</div>
@endsection