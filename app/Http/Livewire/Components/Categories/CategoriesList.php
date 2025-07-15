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
        if ($this->onlyLeaf) {
            // Apenas categorias que não são pai nem subcategoria de ninguém
            $this->categories = $categoryService->onlyStandaloneCategories();
        } else {
            $this->categories = \App\Models\Categoria::whereNotNull('parent_id')
            ->orderBy('ordem')
            ->get();
        }
        return view('livewire.components.categories.categories-list');
    }
}