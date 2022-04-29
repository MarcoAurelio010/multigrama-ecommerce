<?php

namespace App\Http\Livewire\Site;

use App\Models\Categoria;
use App\Models\Produtos;
use App\Services\AtributoService;
use App\Services\CategoriaService;
use App\Services\ProdutoService;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Database\Eloquent\Builder;

class Products extends Component
{
    use WithPagination;

    /** @var string */
    public $search = '';

    /** @var array */
    public $filters = [];

    /** @var array */
    public $combinadosIds = [];

    /** @var int */
    public $subCategoryId;

    public Categoria $category;

    /** @var Atributos */
    public $attributes = [];

    /** @var string */
    public $ordering;

    /** 
     * Final price
     * @var array
     */
    public $priceFilter;

    protected $paginationTheme = 'bootstrap';

    protected $listeners = [
        'addAttrValue'
    ];

    public function mount(CategoriaService $categoryService, $categoryId = null)
    {
        $this->search = request()->search ?? '';
        if (filled($categoryId)) {
            $this->category = $categoryService->find($categoryId);
        }
    }
    public function render()
    {
        $products = $this->applyFiltersAndOrdering(app()->make(ProdutoService::class), app()->make(AtributoService::class));
        return view('livewire.site.products', ['products' => $products]);
    }

    public function applyFiltersAndOrdering(ProdutoService $prodService, AtributoService $attrService)
    {
        $queryBuilder = $prodService->query();
        if (count($this->filters) > 0) {
            $queryBuilder = $prodService->filters($this->filters);
        }
        if (isset($this->category) && filled($this->category)) {
            $queryBuilder = $prodService->whereCategory($this->category->id, $queryBuilder);
        }
        if (filled($this->search)) {
            $queryBuilder = $prodService->search('nome', $this->search, true, $queryBuilder);
        }
        if ($this->ordering) {
            if ($this->ordering === Produtos::SORT_BY_AZ) {
                $queryBuilder = $prodService->orderBy(Produtos::SORT_BY_AZ, 'asc', true, $queryBuilder);
            }
            if ($this->ordering === Produtos::SORT_BY_RELEVANCE) {
                $queryBuilder = $prodService->orderBy(Produtos::SORT_BY_RELEVANCE, 'desc', true, $queryBuilder);
            }
            if ($this->ordering === 'precoCrescente') {
                $queryBuilder = $prodService->orderBy('preco', 'asc', true, $queryBuilder);
            }
            if ($this->ordering === 'precoDecrescente') {
                $queryBuilder = $prodService->orderBy('preco', 'desc', true, $queryBuilder);
            }
            //metodo abaixo para utilizar quando estivermos com o range com 'bolinhas' implementado
            if ($this->ordering === Produtos::SORT_BY_PRICE) {
                if (filled($this->priceFilter)) {
                    $queryBuilder = $prodService->priceFilter($queryBuilder, $this->priceFilter);
                }
            }
        }
        $queryBuilder = $prodService->withImagesProduct($queryBuilder, true);
        $this->emit('updateSelectedAttribute', $this->filters);

        /** @var Builder */
        $queryBuilderAllProducts = clone $queryBuilder;
        $combinadosIds = $queryBuilderAllProducts->get()->map->combinados->flatten()->pluck('id')->toArray();
        if (count($this->filters) === 0) {
            $this->combinadosIds = $combinadosIds;
        }
        if(blank($combinadosIds)){
            $combinadosIds = $this->combinadosIds;
        }
        $this->attributes = $attrService->allWithValues($combinadosIds);
        return $queryBuilder->paginate(config('app.products_list_per_page'));
    }

    public function addAttrValue($attrValue)
    {
        if (
            array_key_exists($attrValue['id_atributo'], $this->filters) &&
            $this->filters[$attrValue['id_atributo']] === $attrValue['id']
        ) {
            unset($this->filters[$attrValue['id_atributo']]);
        } else {
            $this->filters[$attrValue['id_atributo']] = $attrValue['id'];
        }
    }

    public function clearFilters()
    {
        $this->filters = [];
    }
}
