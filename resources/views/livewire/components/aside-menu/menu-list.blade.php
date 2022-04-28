<div>
    <div class="menu-bag__wrapper @if($modalOpen) active @endif">
        <div class="menu-bag__close"></div>
        <div class="menu-bag">
            <div class="menu-bag__header__wrapper">
                <div class="menu-bag__header">
                    <a class="menu-btn menu-btn__bag" id="btnCloseAsideMenu" title="Fechar menu">
                        <img src="{{asset('img/default-assets/times-solid.svg')}}" alt="Abrir menu">
                    </a>
                    <h2 class="menu-bag__title">Seus produtos</h2>
                </div>
                @if(count($products) === 0)
                    <p class="text-center pt-2">Nenhum produto na sacola no momento.</p>
                @else
                    <div class="menu-bag__product">
                        <p>Produtos</p>
                        <p>Qtd.</p>
                    </div>
                    <hr class="menu-bag__separator">
                @endif
            </div>
    
            <ul class="menu-bag__list">
                @foreach ($products as $key => $product)
                    <livewire:components.aside-menu.menu-item :product="$product" :key="'menu_item_product'.$key" />
                @endforeach
            </ul>
    
            <div class="menu-bag__cta">
                <div class="menu-bag__price">
                    <strong>Subtotal: R$ {{number_format($value_total,2,",",".")}}</strong>
                </div>
                <button class="btn btn__third" onclick="location.href='@if(Auth::check()){{route('checkout')}} @else {{route('checkout',['checkout' => true])}} @endif'" @if(count($products) === 0) disabled @endif>Finalizar Compra</button>
            </div>
        </div>
    </div>
</div>

