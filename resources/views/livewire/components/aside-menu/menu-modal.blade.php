<div class="modal fade" id="removeItemModal" tabindex="-1" role="dialog" aria-labelledby="removeItemModal" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"></h5>
                <button type="button" class="btn__modal-close" data-dismiss="modal" aria-label="Close">
                    <img src="{{asset('img/default-assets/times-solid.svg')}}" alt="Fechar menu">
                </button>
            </div>
            <div class="modal-body">
                Você tem certeza que deseja <br><strong>REMOVER O ITEM</strong> da sacola?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn__hollow--dark" wire:click="$emit('removeProductToCart',{{$productId}})" data-dismiss="modal">Remover Item</button>
                <button type="button" class="btn btn__primary" data-dismiss="modal">Voltar</button>
            </div>
        </div>
    </div>
</div>