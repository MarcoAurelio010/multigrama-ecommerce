<?php

namespace App\Http\Livewire\Admin;

use App\Models\Atributos;
use App\Models\Imagens;
use App\Models\Produtos;
use App\Models\ProdutosCombinados;
use App\Services\AtributoValueService;
use App\Services\CategoriaService;
use App\Services\ProdutoCombinadoService;
use App\Services\ProdutoPedidoService;
use App\Services\ProdutoService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Livewire\Component;
use Livewire\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class CreateProduct extends Component
{
    use WithFileUploads;

    /**
     * @var string
     */
    public $search = '';

    /** @var Produtos|null */
    public $produto = null;

    /** @var TemporaryUploadedFile|null */
    public $photo = null;

    /** @var TemporaryUploadedFile[] */
    public $photos = [];

    /** @var string|null */
    public $imageTarget = null;

    /** @var int|null */
    public $imageIndex = null;

    /** @var int|null */
    public $produtoId = null;

    /**
     * @var array
     */
    public $imagens = [];

    /**
     * @var Collection
     */
    public $relacionados = [];

    /**
     * @var array
     */
    public $imagensProdutos = [];

    /** @var array */
    public $produtosCombinados = [];

    /** @var array */
    public $categoriasId = [];

    public $listeners = [
        'refreshProdutoEspecificacao'
    ];

    /** @var ProdutoService */
    protected $produtoService;

    /** @var ProdutoPedidoService */
    protected $produtoPedidoService;

    /** @var CategoriaService */
    protected $categoriaService;

    /** @var ProdutoCombinadoService */
    protected $produtoCombinadoService;

    /** @var AtributoValueService */
    protected $atributoValueService;

    public $rules = [
        'produto.nome' => 'required',
        'produto.tem_atributos' => 'required',
        'produto.status' => 'required',
        'produto.detalhes' => 'required',
        'produto.sku' => 'required',
        'produto.qtd_estoque' => 'required_if:produto.tem_atributos,0',
        'produto.especificacao' => 'required',
        'produto.preco' => 'required|string|min_money',
        'produto.altura' => 'required|min:0.5|max:20',
        'produto.largura' => 'required|min:0.5|max:20',
        'produto.comprimento' => 'required|min:0.5|max:20',
        'produto.peso' => 'required|min:0.5|max:20',
        'categoriasId' => 'required|array|min:1',
        'produtosCombinados.*.cor_id' => 'sometimes|nullable|integer',
        'produtosCombinados.*.tamanho_id' => 'sometimes|nullable|integer',
        'produtosCombinados.*.preco' => 'required|string|min_money',
    ];

    public function __construct()
    {
        parent::__construct();
        $this->produtoService = app()->make(ProdutoService::class);
        $this->categoriaService = app()->make(CategoriaService::class);
        $this->produtoCombinadoService = app()->make(ProdutoCombinadoService::class);
        $this->atributoValueService = app()->make(AtributoValueService::class);
        $this->produtoPedidoService = app()->make(ProdutoPedidoService::class);
    }

    /**
     * @param int|null $product ID fornecido na URL
     * @return void
     */
    public function mount(int $product = null)
    {
        if ($product === null) {
            $this->produto = new Produtos();
            $this->produto->status = Produtos::STATUS_ACTIVE;
            $this->produto->tem_atributos = 0;
            return;
        }

        $this->loadProduto($product);
    }

    public function toggleCategoria(string $categoriaId)
    {
        $id = (int) $categoriaId;
        $index = array_search($id, $this->categoriasId);
        if ($index === false) {
            $this->categoriasId[] = $id;
        } else {
            array_splice($this->categoriasId, $index, 1);
        }
    }

    /**
     * @param int $id
     * @return void
     */
    public function loadProduto(int $id)
    {
        /** @var Produtos|null */
        $produto = $this->produtoService->find($id);

        if (!$produto) {
            session()->flash('message', 'Produto não encontrado.');
            return redirect()->to('/admin/products');
        }

        $this->produto = $produto;
        $this->produto->preco = formatPrice($produto->preco, false);
        $this->produto->peso = formatPrice($produto->peso, false);
        $this->produto->largura = formatPrice($produto->largura, false);
        $this->produto->altura = formatPrice($produto->altura, false);
        $this->produto->comprimento = formatPrice($produto->comprimento, false);

        $this->categoriasId = $produto->categorias->pluck('id')->toArray();
        $this->produtosCombinados = $produto->combinados->each(function (ProdutosCombinados $produtoCombinado, $index) {
            $this->imagensProdutos[$index] = $produtoCombinado->imagens->toArray();
            $produtoCombinado->preco = formatPrice($produtoCombinado->preco, false);
            $produtoCombinado->cor_id = optional($produtoCombinado->getAtributoByTipo(Atributos::TYPE_COLOR))->id;
            $produtoCombinado->tamanho_id = optional($produtoCombinado->getAtributoByTipo(Atributos::TYPE_SIZE))->id;
            $this->photos[] = null;
        })->toArray();

        $this->imagens = $this->produto->imagens->toArray();

        $this->loadRelacionados();
        $this->dispatchBrowserEvent('product-loaded');
    }

    public function addCombinado()
    {
        $this->produtosCombinados[] = [
            'status' => Produtos::STATUS_ACTIVE,
            'id_produto' => $this->produto->id,
            'nome' => $this->produto->nome,
            'detalhes' => $this->produto->detalhes,
            'sku' => $this->produto->sku . '-' . (count($this->produtosCombinados) + 1),
            'preco' => $this->produto->preco,
            'qtd_estoque' => 0,
        ];
    }

    public function removeCombinado(int $index): bool
    {
        if ($produtoCombinadoId = data_get($this->produtosCombinados[$index], 'id', null)) {
            if ($this->produtoPedidoService->combinadoWasOrdered($produtoCombinadoId)) {
                $this->getErrorBag()
                    ->add('remove-combinado', 'Não é possível excluir produto combinado, pois já foi atrelado a um pedido.');
                return false;
            };
        }

        array_splice($this->produtosCombinados, $index, 1);
        return true;
    }

    public function delete()
    {
        return DB::transaction(function () {
            $results = collect();
            foreach ($this->produtosCombinados as $index => $_) {
                $results->add(['result' => $this->removeCombinado($index)]);
            }

            if ($results->some('result', '=', false)) {
                $this->getErrorBag()
                    ->add('remove', 'Não é possível excluir produto, pois já foi atrelado a um pedido.');
                DB::rollBack();
                return;
            }

            $this->syncCombinados();
            $this->produtoService->delete($this->produto);
            session()->flash('message', 'Produto removido com sucesso.');
            return redirect()->route('admin.products.index');
        });
    }

    public function save()
    {
        $updating = $this->produto->id;
        $this->validate();

        if ($this->produto->tem_atributos && count($this->produtosCombinados) === 0) {
            $this->getErrorBag()
                ->add('produtosCombinados', 'Não é possível adicionar um produto com atributos sem incluir pelo menos uma variação.');
            return false;
        }

        DB::transaction(function () use ($updating) {
            $this->produto->preco = parseNumber($this->produto->preco);
            $this->produto->peso = parseNumber($this->produto->peso);
            $this->produto->largura = parseNumber($this->produto->largura);
            $this->produto->altura = parseNumber($this->produto->altura);
            $this->produto->comprimento = parseNumber($this->produto->comprimento);

            if ($updating) {
                $this->produtoService->update($this->produto, $this->produto->toArray());
            } else {
                $this->produto = $this->produtoService->create(
                    array_merge(
                        [
                            'status' => Produtos::STATUS_ACTIVE,
                        ],
                        $this->produto->toArray(),
                    )
                );
            }

            if (!$this->produto->tem_atributos) {
                $this->produtosCombinados = [
                    [
                        'id' => isset($this->produtosCombinados[0]) ? $this->produtosCombinados[0]['id'] : null,
                        'status' => Produtos::STATUS_ACTIVE,
                        'id_produto' => $this->produto->id,
                        'preco' => $this->produto->preco,
                        'nome' => $this->produto->nome,
                        'detalhes' => $this->produto->detalhes,
                        'sku' => $this->produto->sku,
                        'qtd_estoque' => $this->produto->qtd_estoque,
                        'combinacao_atributos' => null,
                    ]
                ];
            }

            $this->produto->categorias()->sync($this->categoriasId);

            $this->syncCombinados();
        });

        if (!$updating) {
            return $this->redirect(route('admin.products.edit', ['product' => $this->produto->id]));
        }

        $this->loadProduto($this->produto->id);
    }

    public function syncCombinados()
    {
        $produtosCombinadosIds = [];

        foreach ($this->produtosCombinados as $produtoCombinado) {
            $produtoCombinado['preco'] = parseNumber($produtoCombinado['preco']);
            $produtoCombinado['id_produto'] = $this->produto->id;

            if (!isset($produtoCombinado['id'])) {
                $model = $this->produtoCombinadoService->create($produtoCombinado);
                $this->produtoCombinadoService->updateAtributos($model, $produtoCombinado);
                $produtosCombinadosIds[] = $model->id;
                continue;
            }

            /** @var ProdutosCombinados */
            $produtoCombinadoModel = $this->produtoCombinadoService->find($produtoCombinado['id']);
            $this->produtoCombinadoService->update($produtoCombinadoModel, $produtoCombinado);
            $this->produtoCombinadoService->updateAtributos($produtoCombinadoModel, $produtoCombinado);
            $produtosCombinadosIds[] = $produtoCombinado['id'];
        }

        $deleteCombinadoIds = $this->produto->combinados->pluck('id')->diff($produtosCombinadosIds);
        foreach ($deleteCombinadoIds as $combinadoId) {
            $this->produtoCombinadoService->delete($combinadoId);
        }
    }

    public function setImagemVariables(int $produtoId, string $imageTarget, ?int $imageIndex)
    {
        $this->produtoId = $produtoId;
        $this->imageTarget = $imageTarget;
        $this->imageIndex = $imageIndex;
    }

    public function updatedPhoto()
    {
        $this->setImagemVariables($this->produto->id, 'imagens', null);
        $this->uploadImage();
    }

    public function updatedPhotos($_, $key)
    {
        $idCombinado = $this->produtosCombinados[$key]['id'];
        $this->setImagemVariables($idCombinado, 'imagensProdutos', $key);
        $this->uploadImage();
    }

    public function uploadImage()
    {
        $photoReference = $this->imageIndex !== null ? $this->photos[$this->imageIndex] : $this->photo;
        $columnTarget = $this->imageIndex !== null ? 'id_produto_combinado' : 'id_produto';

        $path = $this->produto::DIR_UPLOADS_IMAGES;
        $filename = md5($this->produtoId . time()) . '.' . $photoReference->guessExtension();
        $tempPath = $photoReference->store('temp');
        File::move(storage_path('app/' . $tempPath), public_path($path . '/' . $filename));

        $imagem = new Imagens([
            'source' => $filename,
            $columnTarget => $this->produtoId,
        ]);

        $imagem->save();

        $index = null;
        if ($this->imageIndex !== null) {
            $this->{$this->imageTarget}[$this->imageIndex][] = $imagem->toArray();
            $index = count($this->{$this->imageTarget}[$this->imageIndex]);
        } else {
            $this->{$this->imageTarget}[] = $imagem->toArray();
            $index = count($this->{$this->imageTarget});
        }

        $this->dispatchBrowserEvent('image-updated', [
            'index' => $index,
            'produtoId' => $this->produtoId,
            'imageIndex' => $this->imageIndex,
        ]);

        $photoReference = null;
        $this->produtoId = null;
        $this->imageIndex = null;
        $this->imageTarget = null;
    }

    public function setImagemVariablesAndDeleteImagem(int $produtoId, string $imageTarget, ?int $imageIndex, $id, $index)
    {
        $this->setImagemVariables($produtoId, $imageTarget, $imageIndex);
        $this->deleteImagem($id, $index);
    }

    public function deleteImagem($id, $index)
    {
        $imagem = Imagens::find($id);
        $path = $imagem->source;

        if (file_exists($path)) {
            unlink($path);
        }

        $imagem->delete();

        $updatedIndex = null;
        if ($this->imageIndex !== null) {
            array_splice($this->{$this->imageTarget}[$this->imageIndex], $index, 1);
            $updatedIndex = count($this->{$this->imageTarget}[$this->imageIndex]);
        } else {
            array_splice($this->{$this->imageTarget}, $index, 1);
            $updatedIndex = count($this->{$this->imageTarget});
        }

        $this->dispatchBrowserEvent('image-updated', [
            'index' => $updatedIndex,
            'produtoId' => $this->produtoId,
            'imageIndex' => $this->imageIndex,
        ]);
    }

    public function render()
    {
        $queryBuilder = null;
        if (filled($this->search)) {
            $queryBuilder = Produtos::query()
                ->orWhere('sku', 'like', '%' . $this->search  . '%')
                ->orWhere('nome', 'like', '%' . $this->search  . '%');
        }
        $produtos = $this->produtoService->withRelation('categorias', false, $queryBuilder)->reject(function ($value) {
            return (in_array($value->id, collect($this->relacionados)->pluck('id_produto_relacionado')->toArray()) || $value->id == $this->produto->id);
        });
        $categorias = $this->categoriaService->whereWithoutSubCategories(null, false);
        $tamanhos = $this->atributoValueService->byTamanhos();
        $cores = $this->atributoValueService->byCores();

        return view('livewire.admin.create-product', [
            'categorias' => $categorias,
            'tamanhos' => $tamanhos,
            'cores' => $cores,
            'produtos' => $produtos,
        ])->layout('layouts.admin', ['hide_menu' => true]);
    }

    public function addRelacionado($produtoRelacionadoId)
    {
        $this->produto->relacionados()->create([
            'id_produto' => $this->produto->id,
            'id_produto_relacionado' => $produtoRelacionadoId,
        ]);
        $this->loadRelacionados();
    }

    public function removeRelacionado($produtoRelacionadoId)
    {
        $this->produto->relacionados()
            ->where('id', $produtoRelacionadoId)
            ->delete();
        $this->loadRelacionados();
    }

    public function loadRelacionados()
    {
        $this->relacionados = $this->produto->relacionados()->get();
    }

    public function refreshProdutoEspecificacao($content)
    {
        $sanitized = str_replace(' style=""', '', $content);
        $this->produto->especificacao = $sanitized;
    }
}
