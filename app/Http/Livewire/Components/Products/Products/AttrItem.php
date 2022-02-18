<?php

namespace App\Http\Livewire\Components\Products\Products;

use Livewire\Component;

class AttrItem extends Component
{
    public $attributeValues;

    public function render()
    {
        return view('livewire.components.products.products.attr-item');
    }
}
