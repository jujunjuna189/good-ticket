@extends('layouts.app_layout', ['nav_header' => true])
@section('content')
<div class="az-signin-wrapper">
    <div class="az-card-signin" style="height: auto; margin-top: 5%">
        <div class="az-signin-header">
            <div class="mb-4">
                <h2>Good Ticket</h2>
                <span>Fill in the form correctly</span>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="form-group">
                    <label>Name</label>
                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>

                    @error('name')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">

                    @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div><!-- form-group -->
                <div class="form-group">
                    <label>Password</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">

                    @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div><!-- form-group -->
                <div class="form-group">
                    <label>Confirmation Password</label>
                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                </div>
                <div class="text-right">
                    <button class="btn btn-primary btn-block rounded">Sign Up</button>
                </div>
            </form>
        </div><!-- az-signin-header -->
        <div class="az-signin-footer pt-3">
            <!-- <p><a href="">Forgot password?</a></p> -->
            <p>Already have an account ? <a href="{{ route('login') }}">Sign In</a></p>
        </div>
    </div><!-- az-card-signin -->
</div><!-- az-signin-wrapper -->
@endsection