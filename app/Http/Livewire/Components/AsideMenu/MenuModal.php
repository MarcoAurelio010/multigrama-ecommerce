<?php

namespace App\Http\Livewire\Components\AsideMenu;

use Livewire\Component;

class MenuModal extends Component
{
    public int $productId;

    protected $listeners = [
        'deleteProductToConfirm'
    ];

    public function render()
    {
        return view('livewire.components.aside-menu.menu-modal');
    }

    public function deleteProductToConfirm($productId)
    {
        $this->productId = $productId;
        $this->dispatchBrowserEvent('confirmRemoveProduct');
    }
}
