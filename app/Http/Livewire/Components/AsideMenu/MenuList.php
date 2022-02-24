<?php

namespace App\Http\Livewire\Components\AsideMenu;

use Exception;
use Livewire\Component;

class MenuList extends Component
{
    public $value_total = 0;

    public $products = [];

    public $modalOpen = false;

    protected $listeners = [
        'addProductToCart',
        'cleanCart',
        'removeProductToCart',
        'changeQuantityProduct',
        'openModalCart'
    ];

    public function render()
    {
        $this->updateCart();
        return view('livewire.components.aside-menu.menu-list');
    }

    public function addProductToCart($product, int $quantity)
    {
        try {
            if (session()->has(["products." . $product['id']])) {
                return $this->changeQuantityProduct($product, $quantity);
            }
            if ($quantity > $product['qtd_estoque']) {
                throw new Exception('Quantidade solicitada indisponível.');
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
        } catch (Exception $e) {
            session()->flash('errors', [$e->getMessage()]);
        }
    }

    public function changeQuantityProduct($product, int $quantity)
    {
        try {
            if (!session()->has(["products." . $product['id'] . ".quantity"])) {
                $this->addProductToCart($product, $quantity);
            }
            $quantityProduct = session()->get("products." . $product['id'] . ".quantity");
            if ($quantityProduct + $quantity === 0) {
                return;
            }
            if ($quantityProduct + $quantity > $product['qtd_estoque']) {
                throw new Exception("Quantidade solicitada do produto " . $product['nome'] . " indisponível.");
            }
            $newQuantity = $quantityProduct += $quantity;
            session()->put("products." . $product['id'] . ".quantity", $newQuantity);
            $this->products[$product['id']]['quantity_of_items'] = $newQuantity;
            $this->emit('updateQuantityProduct', $product['id'], $newQuantity);
            $this->modalOpen = true;
        } catch (Exception $e) {
            session()->flash('errors', [$e->getMessage()]);
        }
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
        $this->emit('updateCartItems');
    }

    public function cleanCart()
    {
        if (session()->has(['products'])) {
            session()->forget('products');
        }
        $this->products = [];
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
