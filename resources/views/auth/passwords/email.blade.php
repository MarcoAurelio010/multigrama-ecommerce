@extends('layouts.app')
@section('content')
    <section class="login-background">
        <div class="login-container">
            <div class="signup-options">
                <div class="options-left">
                    <a href="{{route('login')}}"><img src="{{asset('img/default-assets/banner_setaesq_icn.svg')}}"></a>
                    <p>Esqueci minha senha</p>
                </div>
            </div>
            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="login-inputs">
                    <div class="login-email-wrapper">
                        <input id="email" type="email" class="login-email form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Email">
                        <img class="login-email-ico" src="{{asset('img/default-assets/email_icn.svg')}}">
                    </div>
                    @error('email')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="login-button-div">
                    <button class="btn btn__primary login-button" type="submit">Enviar link</button>
                    <p>Ainda não possui uma conta?</p>
                    <a href="{{route('register')}}">Cadastre-se</a>
                </div>
            </form>
        </div>
    </section>
    <hr class="separator">
@endsection
