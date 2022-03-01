<?php

namespace App\Http\Livewire\Site;

use App\Models\Produtos;
use App\Models\ProdutosCombinados;
use App\Services\ProdutoCombinadoService;
use App\Services\ProdutoService;
use Livewire\Component;

class Product extends Component
{
    public Produtos $product;

    public ProdutosCombinados $productCombined;

    public bool $prodCombNotFound = false;

    public bool $attrNotSelected;

    /** @var Collect */
    public $images;

    /** @var Collect */
    public $imagesProduct;

    /** @var Collect */
    public $attributes = [];

    /** @var array */
    public $attrSelected = array();

    /** @var int */
    public $quantity = 1;
    
    /** @var Collection */
    public $relatedProducts = [];

    protected $listeners = [
        'addAttrValue',
    ];

    public function mount(ProdutoService $productService, int $id)
    {
        $product = $productService->findWithRelations($id);
        if (!$product) {
            session()->flash('errors', ['Produto não encontrado.']);
            return redirect()->back();
        }
        $this->product = $product;
        $this->relatedProducts = $product->relacionados;
        if ($this->product->tem_atributos) {
            $this->attributes = $product->combinados->map->atributos->flatten()->map->atributoValor->flatten()->groupBy('id_atributo')->map->unique();
            $prodCombined = null;
        } else {
            $this->attributes = [];
            $prodCombined = $product->combinados->first();
        }
        $this->updateProductCombined($prodCombined);
        // $this->getAttributesProductCombined();
    }

    public function render()
    {
        $this->dispatchBrowserEvent('updateCarousel');
        return view('livewire.site.product');
    }

    public function searchProductCombined(ProdutoCombinadoService $prodCombService)
    {
        if ($this->attrNotSelected) {
            return;
        }
        $queryBuilder = $prodCombService->where('id_produto', '=', $this->product->id, true);
        $queryBuilder = $prodCombService->where('combinacao_atributos', '=', json_encode($this->attrSelected), true, $queryBuilder);
        $productCombined = $prodCombService->with(['imagens', 'atributos.atributoValor.atributo', 'produto'], false, $queryBuilder);
        if (count($productCombined) === 1) {
            $this->prodCombNotFound = false;
            return $this->updateProductCombined($productCombined->first());
        }
        if (count($productCombined) === 0) {
            $this->prodCombNotFound = true;
            $this->quantity = 1;
            $this->images = $this->imagesProduct;
        }
    }

    public function addAttrValue($attrValue)
    {
        if (array_key_exists($attrValue['atributo']['id'], $this->attrSelected ?? [])) {
            if ($this->attrSelected[$attrValue['atributo']['id']] !== $attrValue['id']) {
                $this->attrSelected[$attrValue['atributo']['id']] = $attrValue['id'];
            }
        } else {
            $this->attrSelected[$attrValue['atributo']['id']] = $attrValue['id'];
        }
        ksort($this->attrSelected);
        $this->emit('updateSelectedAttribute', $this->attrSelected);
        $this->checkAttrSelected();
        $this->searchProductCombined(app()->make(ProdutoCombinadoService::class));
    }

    public function updateProductCombined($productCombined = null)
    {
        if (empty($productCombined)) {
            $this->attrNotSelected = true;
            $this->imagesProduct = $this->product->imagens;
            $this->images = $this->imagesProduct;
        } else {
            if (!empty($this->productCombined) && $productCombined->id !== $this->productCombined->id) {
                $this->quantity = 1;
            }
            $this->attrNotSelected = false;
            $this->productCombined = $productCombined;
            if($this->product->tem_atributos === 0){
                $this->imagesProduct = $this->product->imagens;
                $this->images = $this->imagesProduct;
            } else {
                $this->images = $productCombined->imagens;
            }
        }
    }

    public function decreaseTheAmount()
    {
        if ($this->prodCombNotFound || $this->attrNotSelected) {
            return;
        }
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function increaseTheAmount()
    {
        if ($this->prodCombNotFound || $this->attrNotSelected) {
            return;
        }
        if ($this->quantity < $this->productCombined->qtd_estoque) {
            $this->quantity++;
        }
    }

    public function checkAttrSelected()
    {
        if (count($this->attrSelected ?? []) === count($this->attributes ?? [])) {
            $this->attrNotSelected = false;
        } else {
            $this->attrNotSelected = true;
        }
    }

    //TODO: Função usada para quando receber um produto combinado buscar os atributos e preencher a variavel attrSelected
    // public function getAttributesProductCombined()
    // {
    //     if (!$this->attrNotSelected) {
    //         $attrsSelected = $this->productCombined->atributos->flatten()->map->atributoValor->flatten()->groupBy('id_atributo')->map->first()->toArray();
    //         foreach ($attrsSelected as $key => $attrSelected) {
    //             $this->attrSelected[$key] = $attrSelected['id'];
    //         }
    //     }
    // }
}
