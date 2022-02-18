@extends('layouts.admin')

@section('content')

<header class="admin__header flex space">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="admin__header__title">banner principal</h1>
            <div class="d-flex">
                <button href="#" class="admin__header__cta-btn" data-toggle="modal" data-target="#modal_order">Ordernar banners</button>
                <a href="{{route('admin.banners.create')}}" class="admin__header__cta-btn ml-3">Criar banner</a>
            </div>
        </div>
    </div>
</header>    

<div class="container-fluid banner-preview">
    @if(count($banners) === 0)
        <p class="text-center">Não há banners cadastrados no momento.</p>
    @endif
    <div class="owl-carousel owl-carousel--banners">
        @foreach ($banners as $banner)
            <div class="banner-preview-item">
                <div class="item">
                    <img src="@if (!blank($banner->imagem)) {{asset('img/uploads/banners/'.$banner->imagem)}} @else {{asset('img/uploads/banners/banner_placeholder.jpg')}} @endif" class="carousel__banner" alt="Imagem do produto">
                    <div class="carousel__wrapper variation{{$banner->modelo}}">
                        <h1 class="carousel__title">
                            {!!$banner->texto!!}
                            <p>{{$banner->sub_texto}}</p>
                        </h1>
                        @if($banner->botao)
                            <a class="btn btn__banner" href="{{$banner->link_botao}}">{{$banner->texto_botao}}</a>
                        @endif
                    </div>
                </div>
                <div class="banner-preview-mask"></div>
                <div class="banner-preview-options">
                    <a href="{{route('admin.banners.variation',['id' => $banner->id])}}" title="Editar modelo">
                        <i class="las la-align-center"></i>
                    </a>
                    <a href="{{route('admin.banners.edit',['id' => $banner->id])}}" title="Editar">
                        <i class="las la-pencil-alt"></i>
                    </a>
                    <form action="{{ route('admin.banners.destroy', ['id' => $banner->id]) }}" id="delete-banner-{{$banner->id}}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="show-modal-delete-banner" title="Excluir" data-banner="{{$banner->id}}">
                            <i class="las la-trash-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Modal ORDER -->
<div class="modal fade change__banner__order" id="modal_order" tabindex="-1" role="dialog" aria-labelledby="Modal de confirmação de exclusão" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <div id="sortable">
                    @if(count($banners) === 0)
                        <div class="banner__order">
                            <p class="text-center">Não há banners no momento</p>
                        </div>
                    @endif
                    @foreach ($banners as $banner)
                        <div class="banner__order" id="{{$banner->id}}">
                            <span>{!!$banner->texto!!}</span>
                            <div class="company_grap_move"><img src="{{asset('img/default-assets/linha_icn_b.svg')}}" alt="Linhas"></div>
                        </div>
                    @endforeach
                </div>
                <div class="row">
                    <form method="post" class="text-center w-100" id="ordination" action="{{route('admin.banners.ordination')}}">
                        @csrf
                        <input type="hidden" id="ordem-ids" name="ordination">
                        <button class="btn btn-success">Salvar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
    
<!-- Modal -->
<div class="modal fade" id="deleteBannerModal" tabindex="-1" role="dialog" aria-labelledby="deleteBannerModal" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"></h5>
                <button type="button" class="btn__modal-close" data-dismiss="modal" aria-label="Close">
                    <img src="{{asset('img/default-assets/times-solid.svg')}}" alt="Fechar menu">
                </button>
            </div>
            <div class="modal-body">
                Você tem certeza que deseja <br><strong>excluir a publicação</strong>?
            </div>
            <div class="modal-footer">
                <input type="hidden" id="bannerId" value="">
                <button type="button" class="btn btn__hollow--dark confirm-delete-banner" >Excluir</button>
                <button type="button" class="btn btn__primary" data-dismiss="modal">Voltar</button>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    window.onload = function(e){
        $("#sortable").sortable({
            update: function ()  {
                let lista = $("#sortable").sortable('toArray');
                $('#ordem-ids').val(lista);
            }
        });
    }

    $(document).on('click','.show-modal-delete-banner',function(){
        var bannerId = $(this).attr('data-banner');
        $('#bannerId').val(bannerId);
        $('#deleteBannerModal').modal('show'); 
    });
    $(document).on('click','.confirm-delete-banner',function(){
        var id = $('#bannerId').val();
        $('#delete-banner-'+id).submit();
    });
</script>

@endsection
