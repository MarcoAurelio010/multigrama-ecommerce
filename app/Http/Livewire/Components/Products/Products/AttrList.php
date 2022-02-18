<?php

namespace App\Http\Livewire\Components\Products\Products;

use Livewire\Component;

class AttrList extends Component
{
    public $attributeValues;

    public function render()
    {
        return view('livewire.components.products.products.attr-list');
    }
}
