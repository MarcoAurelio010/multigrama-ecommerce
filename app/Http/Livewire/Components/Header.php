<?php

namespace App\Http\Livewire\Components;

use App\Services\CategoriaService;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

class Header extends Component
{
    /** @var int */
    public $items_cart = 0;

    /** @var Collection */
    public $categories = [];

    protected $listeners = [
        'updateItemsCart',
        'updatedImagemProfile' => '$refresh',
    ];

    public function render(CategoriaService $categoryService)
    {
        $this->updateItemsCart();
        $queryBuilder = $categoryService->whereWithoutSubCategories();
        $queryBuilder = $categoryService->orderBy('nome', 'asc', true, $queryBuilder);
        $this->categories = $categoryService->limit(config('app.limit_category_header'), $queryBuilder);
        return view('livewire.components.header');
    }

    public function updateItemsCart()
    {
        if (session()->has(['items_cart'])) {
            $this->items_cart = session()->get('items_cart');
        }
    }
}
