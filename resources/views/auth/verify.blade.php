@extends('layouts.app')

@section('content')
<div class="container py-5 d-flex justify-content-center">
    <div class="card p-4 shadow-sm border-0" style="max-width: 420px; width: 100%;">
        <h3 class="fw-bold mb-1">Verify code</h3>
        <p class="text-muted small">Code sent to: <b>{{ session('auth_phone') }}</b></p>

        @if(session('success'))
            <div class="alert alert-success py-2 small">{{ session('success') }}</div>
        @endif
        <div class="alert alert-info py-2 fw-bold text-dark">
            Test code: <span class="fs-5 text-primary">{{ session('test_code') }}</span>
        </div>

        <form action="{{ route('login.verify') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label text-muted small">Verification code</label>
                <input type="text" name="code" class="form-control text-center fs-5 tracking-widest" placeholder="000000" required>
                @error('code') <span class="text-danger small">{{ $message }}</span> @enderror
            </div>
            <button type="submit" class="btn btn-success w-100 fw-semibold mb-2">Verify <i class="bi bi-check-circle"></i></button>
        </form>

        <form action="{{ route('login.send') }}" method="POST">
            @csrf
            <input type="hidden" name="phone" value="{{ session('auth_phone') }}">
            <button type="submit" class="btn btn-outline-secondary w-100 btn-sm">Resend code <i class="bi bi-arrow-counterclockwise"></i></button>
        </form>
    </div>
</div>
@endsection