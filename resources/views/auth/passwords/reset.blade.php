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
                        <input id="email" type="email" class="login-email form-control @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus placeholder="Email">
                        <img class="login-email-ico" src="{{asset('img/default-assets/email_icn.svg')}}">
                    </div>
                    @error('email')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                    <div class="signup-email-wrapper">
                        <input id="password" type="password" class="password signup-email form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Senha">
                        <img class="password-1st-ico" src="{{asset('img/default-assets/senha_icn.svg')}}">
                        <a href="#" class="show-password">
                            <img src="{{asset('img/default-assets/banner_olho_icn.svg')}}">
                        </a>
                    </div>
                    @error('password')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                    <div class="signup-email-wrapper">
                        <input id="password-confirm" type="password" class="password signup-email form-control" name="password_confirmation" required autocomplete="new-password" placeholder="Confirmar Senha">
                        <img class="password-1st-ico" src="{{asset('img/default-assets/senha_icn.svg')}}">
                    </div>
                    @error('password_confirmation')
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
