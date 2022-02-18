@extends('layouts.admin')

@section('content')

<form action="{{route('admin.profile.update',['user' => $user->id])}}" method="POST" enctype="multipart/form-data">
    @csrf
    @method("PATCH")
    <div class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <label for="userPhoto">Foto</label>
                    <div class="admin-profile__picture">
                        <div class="drag-image">
                            @if(isset($user) && filled($user->imagem))
                                <div class="img-preview"style="display: block; border: none;">
                                    <img class="img-already-preview" src="{{asset('img/uploads/profile/'.$user->imagem)}}" alt="">
                                </div>
                            @else
                                <div class="img-preview"style="display: block; border: none;">
                                    <img class="img-already-preview" src="{{asset('img/uploads/profile/profile_placeholder.jpg')}}" alt="">
                                </div>
                            @endif
                            <input type='file' name="imagem" id="userPhoto" class="choose-file drag-image-input" />
                        </div>
                    </div>
                    <div class="admin-profile__picture__label  text-center d-flex flex-column">
                        <small>
                            *Tamanho do logo: 500x500
                        </small>
                        <small>
                            Formatos aceitos: .Jpeg .png
                        </small>
                    </div>
                </div>

                <button type="submit" title="Salvar">
                    <img src="{{asset('img/default-assets/disket_banner_icn_g.svg')}}" alt="Disquete">
                </button>
            </div>

            <div class="row mt-4 pb-5">
                <div class="col-md-4">
                    <div class="form-group">
                        <label class="admin-profile__label" for="nome">NOME</label>
                        <input type="nome" class="form-control mt-2" id="nome" name="nome" value="{{$user->nome}}">
                    </div>
                    <div class="form-group">
                        <label class="admin-profile__label" for="email">E-MAIL</label>
                        <input type="email" class="form-control mt-2" id="email" name="email" value="{{$user->email}}">
                    </div>
                    <div class="form-group">
                        <label class="admin-profile__label" for="cel">CELULAR</label>
                        <input type="text" class="form-control mt-2 phone_with_ddd" id="cel" name="telefone" value="{{$user->telefone}}">
                    </div>
                    <div class="form-group">
                        <label class="admin-profile__label" for="cpf">CPF</label>
                        <input type="text" class="form-control mt-2 cpf" id="cpf" name="cpf" value="{{$user->cpf}}">
                    </div>
                    <div class="form-group">
                        <label class="admin-profile__label" for="senha">NOVA SENHA</label>
                        <input type="password" class="form-control mt-2" id="new_password" name="new_password" value="">
                    </div>
                    <div class="form-group">
                        <label class="admin-profile__label" for="senha">CONFIRMAR SENHA</label>
                        <input type="password" class="form-control mt-2" id="password_repeat" name="password_repeat" value="">
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

@endsection
