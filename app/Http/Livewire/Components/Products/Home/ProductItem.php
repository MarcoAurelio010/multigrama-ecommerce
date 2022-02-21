<?php

namespace App\Http\Livewire\Components\Products\Home;

use App\Models\Produtos;
use Livewire\Component;

class ProductItem extends Component
{
    /**
     * @var bool
     */
    public $withoutLink = false;

    /**
     * @var bool
     */
    public $withoutBag = false;

    /** @var Produtos */
    public Produtos $product;

    public function render()
    {
        return view('livewire.components.products.home.product-item');
    }
}
