@extends('admin.layout')
@section('title', 'Profile & Password')

@section('content')
<div class="row">
    <div class="col-lg-6">
        <form method="POST" action="{{ route('admin.profile.update') }}" class="adm-card p-3">
            @csrf @method('PUT')
            <h2 class="h6 mb-3">Account</h2>
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Login Email</label>
                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" class="form-control" required>
            </div>
            <hr>
            <h2 class="h6 mb-3">Change Password <small class="text-muted fw-normal">(leave blank to keep current)</small></h2>
            <div class="mb-3">
                <label class="form-label">Current Password</label>
                <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror">
                @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">New Password</label>
                    <input type="password" name="password" class="form-control" minlength="8">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" name="password_confirmation" class="form-control" minlength="8">
                </div>
            </div>
            <button class="btn btn-adm"><i class="fa-solid fa-floppy-disk me-1"></i> Update</button>
        </form>
    </div>
</div>
@endsection
