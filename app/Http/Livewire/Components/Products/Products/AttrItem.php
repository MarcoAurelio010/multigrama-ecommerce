<?php

namespace App\Http\Livewire\Components\Products\Products;

use Livewire\Component;

class AttrItem extends Component
{
    public $attributeValues;
    public $ativo = false;

    protected $listeners = [
        'updateSelectedAttribute',
    ];

    public function updateSelectedAttribute($attributes){
        $this->ativo = in_array($this->attributeValue['id'], $attributes);
    }

    public function render()
    {
        return view('livewire.components.products.products.attr-item');
    }
}
