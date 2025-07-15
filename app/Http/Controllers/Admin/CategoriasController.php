<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\StoreSubCategoryRequest;
use Illuminate\Http\Request;
use App\Models\Categoria;
use App\Services\CategoriaService;
use Exception;
use Intervention\Image\ImageManagerStatic as Image;

class CategoriasController extends Controller
{
    /** @var CategoriaService */
    public $categoryService;

    /**
     * CategoriaService constructor
     */
    public function __construct(CategoriaService $categoryService)
    {
        $this->categoryService = $categoryService;
    }
    public function index(Request $request)
    {
        $search = array_key_exists('search', $request->all()) ? $request->search : null;
        $queryBuilder = $this->categoryService->withCount('sub_categorias', true);
        $queryBuilder = $this->categoryService->whereWithoutSubCategories($queryBuilder, true);
        if (filled($search)) {
            $queryBuilder = $this->categoryService->where('nome', 'like', "%$search%", true, $queryBuilder);
        }
        $categories = $this->categoryService->getQuery($queryBuilder);
        return view('admin.categories-list')->with(compact('categories'));
    }

    public function create()
    {
        return view('admin.categories');
    }

    public function edit($id = null)
    {
        try {
            if (filled($id)) {
                $category = $this->categoryService->find($id);
                if (blank($category)) {
                    throw new Exception("Post não encontrado.", 1);
                }
                return view('admin.categories')->with(compact('category'));
            }
        } catch (Exception $e) {
            session()->flash('errors', $e->getMessage());
            return redirect()->route('categories.index');
        }
    }

    public function store(StoreCategoryRequest $request)
    {
        try {
            $id = array_key_exists('id', $request->all()) ? $request->id : null;
            if (filled($id)) {
                $category = $this->categoryService->find($id);
                if (empty($category)) {
                    throw new Exception("Categoria não encontrada.", 1);
                }
            }
            $data = [];
            $data['nome'] = array_key_exists('nome', $request->all()) ? $request->nome : null;

            if ($request->hasFile('imagem') && $request->file('imagem')->isValid()) {
                $string = str_replace(' ', '-', $request->imagem->getClientOriginalName());
                $string = preg_replace('/[^A-Za-z0-9.-]/', '', $string);
                $path = $string;
                $filename = time() . $path;
                Image::make($request->file('imagem')->getRealPath())->orientate()->resize(1920, 500, function ($c) {
                    $c->aspectRatio();
                    $c->upsize();
                })->save(Categoria::DIR_UPLOADS_IMAGES . '/' . $filename);
                $data['imagem'] = $filename;
            }

            if ($request->hasFile('imagem_thumb') && $request->file('imagem_thumb')->isValid()) {
                $string = str_replace(' ', '-', $request->imagem_thumb->getClientOriginalName());
                $string = preg_replace('/[^A-Za-z0-9.-]/', '', $string);
                $path = $string;
                $filename = time() . 'thumb' . $path;
                Image::make($request->file('imagem')->getRealPath())->orientate()->resize(1920, 500, function ($c) {
                    $c->aspectRatio();
                    $c->upsize();
                })->save(Categoria::DIR_UPLOADS_IMAGES . '/' . $filename);
                $data['imagem_thumb'] = $filename;
            }

            if (empty($category)) {
                $category = $this->categoryService->create($data);
            } else {
                $category = $this->categoryService->update($category, $data);
            }
            if (blank($category)) {
                throw new Exception("Erro na criação de uma nova categoria", 1);
            }
            session()->flash('success', 'Categoria criada com sucesso.');
        } catch (Exception $e) {
            session()->flash('errors', [$e->getMessage()]);
        }
        return redirect()->route('admin.categories.index');
    }


    public function multipleDestroy(Request $request)
    {
        try {
            $ids = array_key_exists('ids', $request->all()) ? $request->ids : null;
            if (blank($ids)) {
                throw new Exception("Nenhuma categoria selecionada", 1);
            }
            $queryBuilder = $this->categoryService->whereIn('id', $ids, false, true);
            $queryBuilder = $this->categoryService->whereIn('parent_id', $ids, true, true, $queryBuilder);
            $categories = $this->categoryService->withCount('produtos', false, $queryBuilder);
            if (empty($categories)) {
                throw new Exception("Categoria(s) não encontrada(s)", 1);
            }
            $categoriesWithProduct = [];
            $categories->map(function ($item, $key) use (&$categoriesWithProduct) {
                if ($item->produtos_count > 0) {
                    $categoriesWithProduct[] = $item->nome;
                }
            });
            if (count($categoriesWithProduct) > 0) {
                throw new Exception("Categoria(s) selecionada(s):" . implode(', ', $categoriesWithProduct) . ", possuem produtos vinculados, retire-os e tente novamente.", 1);
            }
            $service = $this->categoryService;
            $categories->map(function ($category) use ($service) {
                $service->delete($category);
            });

            session()->flash('success', 'Categoria(s) deletada(s) com sucesso.');
        } catch (Exception $e) {
            session()->flash('errors', [$e->getMessage()]);
        }
        return redirect()->route('admin.categories.index');
    }

    public function storeSubCategory(StoreSubCategoryRequest $request)
    {
        try {
            $id = array_key_exists('id', $request->all()) ? $request->id : null;
            $categoryId = array_key_exists('categoryId', $request->all()) ? $request->categoryId : null;
            if (filled($id)) {
                $category = $this->categoryService->find($id);
                if (empty($category)) {
                    throw new Exception("Sub categoria não encontrada.", 1);
                }
            }
            $data = [];
            $data['nome'] = array_key_exists('nome', $request->all()) ? $request->nome : null;
            $data['parent_id'] = $categoryId;

             if ($request->hasFile('imagem') && $request->file('imagem')->isValid()) {
                $string = str_replace(' ', '-', $request->imagem->getClientOriginalName());
                $string = preg_replace('/[^A-Za-z0-9.-]/', '', $string);
                $path = $string;
                $filename = time() . $path;
                Image::make($request->file('imagem')->getRealPath())->orientate()->resize(1920, 500, function ($c) {
                    $c->aspectRatio();
                    $c->upsize();
                })->save(Categoria::DIR_UPLOADS_IMAGES . '/' . $filename);
                $data['imagem'] = $filename;
            }
            
            if ($request->hasFile('imagem_thumb') && $request->file('imagem_thumb')->isValid()) {
                $string = str_replace(' ', '-', $request->imagem_thumb->getClientOriginalName());
                $string = preg_replace('/[^A-Za-z0-9.-]/', '', $string);
                $path = $string;
                $filename = time() . 'thumb' . $path;
                Image::make($request->file('imagem_thumb')->getRealPath())->orientate()->resize(1920, 500, function ($c) {
                    $c->aspectRatio();
                    $c->upsize();
                })->save(Categoria::DIR_UPLOADS_IMAGES . '/' . $filename);
                $data['imagem_thumb'] = $filename;
            }

            if (empty($category)) {
                $category = $this->categoryService->create($data);
            } else {
                $category = $this->categoryService->update($category, $data);
            }
            if (blank($category)) {
                throw new Exception("Erro na criação de uma nova sub-categoria", 1);
            }
            session()->flash('success', 'Sub-categoria criada com sucesso.');
        } catch (Exception $e) {
            session()->flash('errors', [$e->getMessage()]);
        }
        return redirect()->route('admin.categories.edit', ['category' => $categoryId]);
    }

    public function destroySubCategory($id, Request $request)
    {
        try {
            $categoryId = array_key_exists('categoryId', $request->all()) ? $request->categoryId : null;
            $subCategory = null;
            if (filled($id)) {
                $subCategory = $this->categoryService->find($id);
            }

            if (blank($subCategory)) {
                throw new Exception("Não encontramos a sub categoria selecionada.", 1);
            }
            $return = $this->categoryService->delete($subCategory);
            if (blank($return)) {
                throw new Exception("Não foi possivel deletar a sub categoria selecionado.", 1);
            }
            session()->flash('success', 'Sub categoria deletado com sucesso.');
        } catch (Exception $e) {
            session()->flash('errors', [$e->getMessage()]);
        }
        return redirect()->route('admin.categories.edit', ['category' => $categoryId]);
    }
}
