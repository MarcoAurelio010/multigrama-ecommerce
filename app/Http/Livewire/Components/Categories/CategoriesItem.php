<?php

namespace App\Http\Livewire\Components\Categories;

use App\Models\Categoria;
use Livewire\Component;

class CategoriesItem extends Component
{
    /** @var Categoria */
    public $category;

    public function render()
    {
        return view('livewire.components.categories.categories-item');
    }
}
