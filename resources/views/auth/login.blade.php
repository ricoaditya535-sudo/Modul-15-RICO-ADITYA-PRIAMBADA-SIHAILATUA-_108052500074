@extends('layouts.app')

@section('content')
<div class="container-sm my-5">
    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="row justify-content-center">
            <div class="p-5 bg-light rounded-3 border col-md-8 col-lg-5">
                <div class="mb-3 text-center">
                    <i class="bi-hexagon-fill fs-1"></i>
                    <h4>Login Data Master</h4>
                </div>
                <hr>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input class="form-control @error('email') is-invalid @enderror"
                        type="text" name="email" id="email" value="{{ old('email') }}" placeholder="Enter Email">
                    @error('email')
                        <div class="text-danger"><small>{{ $message }}</small></div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input class="form-control @error('password') is-invalid @enderror"
                        type="password" name="password" id="password" placeholder="Enter Password">
                    @error('password')
                        <div class="text-danger"><small>{{ $message }}</small></div>
                    @enderror
                </div>

                <div class="mb-3 form-check">
                    <input class="form-check-input" type="checkbox" name="remember"
                        id="remember">
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>

                <hr>
                <div class="d-grid">
                    <button type="submit" class="btn btn-dark btn-lg mt-3"><i class="bi-boxarrow-in-right me-2"></i> Login</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
