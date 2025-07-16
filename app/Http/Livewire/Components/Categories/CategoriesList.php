<?php

namespace App\Http\Livewire\Components\Categories;

use App\Services\CategoriaService;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Component;

class CategoriesList extends Component
{
    /** @var Collection */
    public $categories = [];

    public $onlyLeaf = false;

    public function mount($onlyLeaf = false)
    {
        $this->onlyLeaf = $onlyLeaf;
    }

    public function render(CategoriaService $categoryService)
    {
     
        $this->categories = $categoryService->StandAloneCategoriesAndSubcategories();
        
        return view('livewire.components.categories.categories-list');
    }
}