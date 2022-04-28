@extends('layouts.app')
@section('content')
    <section class="signup-background">
        <div class="signup-container">
            <div class="signup-options">
                <div class="options-left">
                    <a href="{{route('login')}}"><img src="{{asset('img/default-assets/banner_setaesq_icn.svg')}}"></a>
                    <p>Cadastre-se</p>
                </div>
            </div>
            <form action="{{route('register')}}" method="POST">
                @csrf
                <input type="hidden" name="checkout" value={{isset(request()->checkout) ? request()->checkout : 0}}>
                <div class="signup-inputs">
                    <div class="signup-email-wrapper">
                        <input class="signup-email form-control" id="customerSignupNome" inputmode="text" name="nome" value="{{ old('nome') }}" placeholder="Nome completo" autofocus type="text" required>
                        <i class="signup-name-ico las la-user"></i>
                    </div>
                    @error('nome')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                    <div class="signup-email-wrapper">
                        <input class="signup-email form-control" id="customerSignupEmail" inputmode="email" name="email" value="{{ old('email') }}" placeholder="Email" type="email" required>
                        <img class="signup-email-ico" src="{{asset('img/default-assets/email_icn.svg')}}">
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
                        <input class="password signup-email form-control" id="customerSignupConfirmPassword" name="password_confirm" placeholder="Confirmar Senha" type="password" required>
                        <img class="password-1st-ico" src="{{asset('img/default-assets/senha_icn.svg')}}">
                    </div>
                    @error('password_confirm')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="signup-button-div">
                    <button class="btn btn__primary signup-button" type="submit">Cadastrar</button>
                    <p>Já possui uma conta?</p>
                    <a href="{{route('login')}}">Entrar</a>
                </div>
            </form>
        </div>
    </section>
    <hr class="separator">
@endsection