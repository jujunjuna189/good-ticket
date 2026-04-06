@extends('layouts.app_layout', ['nav_header' => true])
@section('content')
<div class="az-signin-wrapper">
    <div class="az-card-signin" style="height: auto; margin-top: 5%">
        <div class="az-signin-header">
            <div class="mb-4">
                <h2>Good Ticket</h2>
                <span>Please sign in to continue</span>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label>Email</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                    @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div><!-- form-group -->
                <div class="form-group">
                    <label>Password</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                    @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                    @enderror
                </div><!-- form-group -->
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                    <label class="form-check-label" for="remember">
                        {{ __('Remember Me') }}
                    </label>
                </div>
                <div class="text-right">
                    <button class="btn btn-primary btn-block rounded">Sign In</button>
                </div>
            </form>
        </div><!-- az-signin-header -->
        <div class="az-signin-footer pt-3">
            <!-- <p><a href="">Forgot password?</a></p> -->
            <p>Don't have an account? <a href="{{ route('register') }}">Create an Account</a></p>
        </div>
    </div><!-- az-card-signin -->
</div><!-- az-signin-wrapper -->
@endsection