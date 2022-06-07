<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Models\Post;
use App\Services\PostService;
use Exception;
use Intervention\Image\ImageManagerStatic as Image;

class PostController extends Controller
{

    /** @var PostService */
    public $postService;

    /**
     * PostController constructor
     */
    public function __construct(PostService $postService)
    {
        $this->postService = $postService;
    }

    public function index()
    {
        $posts = $this->postService->all();
        return view('admin.blog-posts')->with(compact('posts'));
    }

    public function create()
    {
        return view('admin.blog-post');
    }

    public function edit($id)
    {
        try {
            if (filled($id)) {
                $post = $this->postService->find($id);
                if (blank($post)) {
                    throw new Exception("Post não encontrado.", 1);
                }
                return view('admin.blog-post')->with(compact('post'));
            }
        } catch (Exception $e) {
            session()->flash('errors', [$e->getMessage()]);
            return redirect()->route('posts.index');
        }
    }

    public function store(StorePostRequest $request)
    {
        try {
            $id = array_key_exists('id', $request->all()) ? $request->id : null;
            if (filled($id)) {
                $post = $this->postService->find($id);
                if (empty($post)) {
                    throw new Exception("Post não encontrado.", 1);
                }
            }
            $data = [];
            $data['titulo'] = array_key_exists('titulo', $request->all()) ? $request->titulo : null;
            $data['conteudo'] = array_key_exists('conteudo', $request->all()) ? $request->conteudo : null;

            if ($request->hasFile('imagem') && $request->file('imagem')->isValid()) {
                $string = str_replace(' ', '-', $request->imagem->getClientOriginalName());
                $string = preg_replace('/[^A-Za-z0-9.-]/', '', $string);
                $path = $string;
                $filename = time() . $path;
                Image::make($request->file('imagem')->getRealPath())->orientate()->resize(1920, 500, function ($c) {
                    $c->aspectRatio();
                    $c->upsize();
                })->save(Post::DIR_UPLOADS_IMAGES . '/' . $filename);
                $data['imagem'] = $filename;
            } elseif (array_key_exists('post_imagem', $request->all())) {
                $data['imagem'] = $request->post_imagem;
            }

            if (empty($post)) {
                $post = $this->postService->create($data);
            } else {
                $post = $this->postService->update($post, $data);
            }
            if (blank($post)) {
                throw new Exception("Erro na criação de um novo post", 1);
            }
            session()->flash('success', 'Post criado com sucesso.');
        } catch (Exception $e) {
            session()->flash('errors', [$e->getMessage()]);
        }
        return redirect()->route('admin.posts.index');
    }

    public function destroy($id)
    {
        try {
            $post = null;
            if (filled($id)) {
                $post = $this->postService->find($id);
            }

            if (blank($post)) {
                throw new Exception("Não encontramos o post selecionado.", 1);
            }
            $return = $this->postService->delete($post);
            if (blank($return)) {
                throw new Exception("Não foi possivel deletar o post selecionado.", 1);
            }
            session()->flash('success', 'Post deletado com sucesso.');
        } catch (Exception $e) {
            session()->flash('errors', [$e->getMessage()]);
        }
        return redirect()->route('admin.posts.index');
    }
}
