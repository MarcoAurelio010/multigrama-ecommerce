<?php

namespace App\Http\Livewire\Components\Products\Attributes;

use Livewire\Component;

class Size extends Component
{
    public $attributeValue;

    public function render()
    {
        return view('livewire.components.products.attributes.size');
    }
}
