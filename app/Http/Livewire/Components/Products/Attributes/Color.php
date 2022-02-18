<?php

namespace App\Http\Livewire\Components\Products\Attributes;

use Livewire\Component;

class Color extends Component
{
    public $attributeValue;

    public function render()
    {
        return view('livewire.components.products.attributes.color');
    }
}
