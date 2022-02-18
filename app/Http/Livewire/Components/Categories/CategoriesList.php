<?php

namespace App\Http\Livewire\Components\Categories;

use App\Services\CategoriaService;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

class CategoriesList extends Component
{
    /** @var Collection */
    public $categories = [];

    public function render(CategoriaService $categoryService)
    {
        $this->categories = $categoryService->whereWithoutSubCategories(null, false);
        return view('livewire.components.categories.categories-list');
    }
}
