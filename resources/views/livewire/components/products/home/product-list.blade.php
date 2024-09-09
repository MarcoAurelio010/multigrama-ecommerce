<div>
    <div class="product__list row">
        @foreach ($products as $product)
            <div class="col-lg-3 col-md-6 col-sm-6 col-6">
                <livewire:components.products.home.product-item :product="$product" :key="'product_item_' . $product->id" />
            </div>
        @endforeach
    </div>

    <a class="btn btn__cta--products" href="{{ route('site.product.list') }}" aria-label="Ver mais produtos"></a>
</div>
