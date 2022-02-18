<?php

namespace App\Http\Livewire\Components\Products\Home;

use App\Models\Produtos;
use App\Services\ProdutoService;
use Livewire\Component;

class ProductList extends Component
{
    /** @var string */
    public $relevance;

    /** @var int */
    public $limit;

    /** @var string */
    public $realeses;

    /** @var string */
    public $categoryId;

    /** @var array|Collect */
    public $products = [];


    public function mount($categoryId=null){
        $this->categoryId = $categoryId;
    }

    public function render(ProdutoService $produtosService)
    {
        $queryBuilder = $produtosService->query();
        $queryBuilder = $produtosService->withImagesProduct($queryBuilder, true);
        if ($this->categoryId) {
            $queryBuilder = $produtosService->whereCategory( $this->categoryId,$queryBuilder);
        }
        if ($this->realeses) {
            $queryBuilder = $produtosService->orderBy(Produtos::SORT_BY_REALEASE, $this->realeses, true, $queryBuilder);
        }
        if ($this->relevance) {
            $queryBuilder = $produtosService->orderBy(Produtos::SORT_BY_RELEVANCE, $this->relevance, true, $queryBuilder);
        }
        if ($this->limit) {
            $queryBuilder = $produtosService->limit($this->limit, true, $queryBuilder);
        }
        $this->products = $produtosService->withImagesProduct($queryBuilder);
        return view('livewire.components.products.home.product-list');
    }
}
