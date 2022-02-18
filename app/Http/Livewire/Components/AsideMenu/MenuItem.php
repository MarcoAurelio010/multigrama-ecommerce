<?php

namespace App\Http\Livewire\Components\AsideMenu;

use Livewire\Component;

class MenuItem extends Component
{
    public $product;

    protected $listeners = [
        'updateQuantityProduct'
    ];

    public function render()
    {
        return view('livewire.components.aside-menu.menu-item');
    }

    public function updateQuantityProduct(int $productId, int $quantity)
    {
        if (
            isset($this->product['product_combined']) &&
            isset($this->product['product_combined']['id']) &&
            $productId === $this->product['product_combined']['id']
        ) {
            $this->product['quantity'] = $quantity;
        }
    }
}
