@extends('layouts.app')
@section('content')
    <section class="login-background">
        <div class="login-container">
            <div class="signup-options">
                <div class="options-left" style="justify-content: center;">
                    <p>Redefinir senha</p>
                </div>
            </div>
            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                <input type="hidden" name="token" value="{{ $token }}">

                <div class="login-inputs">
                    <div class="login-email-wrapper">
                        <input class="login-email form-control" id="customerLoginEmail" name="email" value="{{ $email ?? old('email') }}" placeholder="Email..." type="email" required autocomplete="email" autofocus>
                        <img class="login-email-ico" src="{{asset('img/default-assets/email_icn.svg')}}">
                    </div>
                    @error('email')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                    <div class="signup-email-wrapper">
                        <input class="password signup-email form-control" id="customerSignupPassword" name="password" placeholder="Senha" type="password" required>
                        <img class="password-1st-ico" src="{{asset('img/default-assets/senha_icn.svg')}}">
                        <a href="#" class="show-password">
                            <img src="{{asset('img/default-assets/banner_olho_icn.svg')}}">
                        </a>
                    </div>
                    @error('password')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                    <div class="signup-email-wrapper">
                        <input class="password signup-email form-control" id="customerSignupConfirmPassword" name="password_confirmation" placeholder="Confirmar Senha" type="password" required>
                        <img class="password-1st-ico" src="{{asset('img/default-assets/senha_icn.svg')}}">
                    </div>
                    @error('password_confirm')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="login-button-div">
                    <button class="btn btn__primary login-button" type="submit">Redefinir</button>
                </div>
            </form>
        </div>
    </section>
    <hr class="separator">
@endsection
