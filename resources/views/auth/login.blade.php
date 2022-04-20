@extends('layouts.app')
@section('content')
    <section class="login-background">
        <div class="login-container">
            <div class="signup-options">
                <div class="options-left">
                    <a href="{{route('site.index')}}"><img src="{{asset('img/default-assets/banner_setaesq_icn.svg')}}"></a>
                    <p>Acesso por E-mail</p>
                </div>
            </div>
            <form action="{{route('login')}}" method="POST">
                @csrf
                <div class="login-inputs">
                    <div class="login-email-wrapper">
                        <input class="login-email form-control" id="customerLoginEmail" inputmode="email" name="email" value="{{ old('email') }}" placeholder="Email" autofocus type="email" required>
                        <img class="login-email-ico" src="{{asset('img/default-assets/email_icn.svg')}}">
                    </div>
                    @error('email')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                    <div class="login-email-wrapper">
                        <input class="password login-email form-control" id="customerLoginPassword" name="password" placeholder="Senha" type="password">
                        <img class="password-1st-ico" src="{{asset('img/default-assets/senha_icn.svg')}}">
                        <a href="#" class="show-password">
                            <img src="{{asset('img/default-assets/banner_olho_icn.svg')}}">
                        </a>
                    </div>
                    @error('password')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                    <div class="login-remember-lostpassword">
                        <a href="{{route('password.request')}}">Esqueci minha senha</a>
                    </div>
                </div>
                <div class="login-button-div">
                    <button class="btn btn__primary login-button" type="submit">Entrar</button>
                    <p>Ainda não possui uma conta?</p>
                    <a href="@if(isset(request()->checkout)){{route('register',['checkout' => request()->checkout])}} @else {{route('register')}} @endif">Cadastre-se</a>
                </div>
            </form>
        </div>
    </section>
    <hr class="separator">
@endsection

