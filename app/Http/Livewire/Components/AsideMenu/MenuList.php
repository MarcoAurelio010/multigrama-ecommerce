<?php

namespace App\Http\Livewire\Components\AsideMenu;

use App\Services\ProdutoCombinadoService;
use Livewire\Component;

class MenuList extends Component
{
    public $value_total = 0;

    public $products = [];

    public $modalOpen = false;

    /** @param ProdutoCombinadoService */
    protected $prodCombService;

    protected $listeners = [
        'addProductToCart',
        'removeProductToCart',
        'changeQuantityProduct',
        'openModalCart'
    ];

    public function __construct()
    {
        parent::__construct();
        $this->prodCombService = app()->make(ProdutoCombinadoService::class);
    }

    public function mount($updateCart = false)
    {
        if ($updateCart) {
            $this->updateCart();
        }
    }

    public function render()
    {
        $this->updateCart();
        return view('livewire.components.aside-menu.menu-list');
    }

    public function addProductToCart($product, int $quantity)
    {
        if (session()->has(["products." . $product['id']])) {
            return $this->changeQuantityProduct($product, $quantity);
        }

        $hasStock = $this->prodCombService->hasStock([$product['id'] => $quantity]);
        if (!$hasStock) {
            return session()->flash('error','Requested quantity not available.');
        }
        $item = [
            'value' => $product['preco'],
            'quantity' => $quantity,
            'product_combined' => $product,
        ];
        session()->put("products." . $product['id'], $item);
        $this->products = [
            $product['id'] => $product,
            'quantity_of_items' => $quantity
        ];
        $this->modalOpen = true;
    }

    public function changeQuantityProduct($product, int $quantity)
    {
        if (!session()->has(['products.' . $product['id'] . '.quantity'])) {
            $this->addProductToCart($product, $quantity);
        }
        $quantityProduct = session()->get('products.' . $product['id'] . '.quantity');
        $newQuantity = $quantityProduct += $quantity;
        if ($newQuantity === 0) {
            return;
        }
        $hasStock = $this->prodCombService->hasStock([$product['id'] => $newQuantity]);
        if (!$hasStock) {
            return;
        }
        session()->put("products." . $product['id'] . ".quantity", $newQuantity);
        $this->products[$product['id']]['quantity_of_items'] = $newQuantity;
        $this->emit('updateQuantityProduct', $product['id'], $newQuantity);
        $this->modalOpen = true;
    }

    public function removeProductToCart(int $productId)
    {
        if (session()->has(["products.$productId"])) {
            session()->forget("products.$productId");
        }
        unset($this->products[$productId]);
    }

    public function updateCart()
    {
        $products = [];
        $total = 0;
        $items = [];
        if (session()->has(['products'])) {
            $products = session()->get('products');
        }
        $this->products = $products;
        if (count($products) > 0) {
            collect($products)->map(function ($product) use (&$total, &$items){
                $total += $product['value'] * $product['quantity'];
                $items[] = in_array($product['product_combined']['id'], $items) ? null : $product['product_combined']['id'];
            });
        }
        $this->value_total = $total;
        session()->put("value_total_products", $total);
        session()->put('items_cart', count($items));
        $this->emit('updateItemsCart');
    }

    public function openModalCart($toggle)
    {
        if ($toggle === 'toggle') {
            $this->modalOpen = $this->modalOpen === true ? false : true;
        } else {
            $this->modalOpen = $toggle;
        }
    }
}
