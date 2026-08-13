@extends('layouts.app')

@section('content')
<div class="container py-5 d-flex justify-content-center">
    <div class="card p-4 shadow-sm border-0" style="max-width: 400px; width: 100%;">
        <h3 class="fw-bold mb-1">Complete profile</h3>
        <p class="text-muted small mb-3">Enter your name</p>

        <form action="{{ route('profile.complete.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label text-muted small">Name</label>
                <input type="text" name="name" class="form-control" placeholder="Name" required>
            </div>
            <button type="submit" class="btn btn-success w-100 fw-semibold">Save <i class="bi bi-person-check"></i></button>
        </form>
    </div>
</div>
@endsection