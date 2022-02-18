@extends('layouts.admin', ['hide_menu' => true])

@section('content')

<div class="admin__login">
    <div class="admin__login__content">
        <form id="adminLogin" action="{{route('login.admin')}}" method="POST">
            @csrf
            @if($errors->all())
                @foreach ($errors->all() as $error)
                    <div class="alert alert-danger" role="alert">
                    {{$error}}
                    </div>
                @endforeach
            @endif
            <img src="{{asset('img/demo-project/Sneakers_logo_icn.svg')}}" class="admin__login__logo" alt="Sneakers logo">
            <div class="login__input__wrapper">
                <img class="login__input__icon" src="{{asset('img/default-assets/menu_emailsb_icn.svg')}}" alt="Email">
                <input class="login__input" type="email" name="email" placeholder="Digite seu e-mail" required> 
            </div>
            <div class="login__input__wrapper">
                <img class="login__input__icon" src="{{asset('img/default-assets/cadeado_icn.svg')}}" alt="Cadeado">
                <input class="login__input" type="password" name="password" placeholder="Digite sua senha" required>
                <a href="#" class="login__input__forgot">?</a>
            </div>
            <button class="btn btn__buy" type="submit">Entrar</button>
        </form>
        <small>
            © Copyright 2021 <strong>CLIXS</strong> - Todos os Direitos Reservados
        </small>
    </div>
</div>

@endsection
