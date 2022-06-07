<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBannerRequest;
use Illuminate\Http\Request;
use App\Models\Banner;
use App\Services\BannerService;
use Exception;
use Intervention\Image\ImageManagerStatic as Image;

class BannersController extends Controller
{
    /** @var BannerService */
    public $bannerService;

    /**
     * Constructor BannersController
     * @param BannerService
     */
    public function __construct(BannerService $bannerService)
    {
        $this->bannerService = $bannerService;
    }

    public function index()
    {
        $banners = $this->bannerService->all();
        return view('admin.main-banner')->with(compact('banners'));
    }

    public function create(Request $request)
    {
        return view('admin.banner-upload');
    }

    public function edit(int $id, Request $request)
    {
        try {
            if (blank($id)) {
                throw new Exception("Erro, Nenhum banner selecionado.", 1);
            }
            $banner = $this->bannerService->find($id);
            if (blank($banner)) {
                throw new Exception("Erro, banner selecionado não foi encontrado.", 1);
            }
            return view('admin.banner-upload')->with(compact('banner'));
        } catch (Exception $e) {
            session()->flash('errors', [$e->getMessage()]);
            return redirect()->route('admin.banners.index');
        }
    }

    public function showVariation(Request $request)
    {
        try {
            $id = array_key_exists('id', $request->all()) ? $request->id : null;
            if (blank($id)) {
                throw new Exception("Erro, Nenhum banner selecionado.", 1);
            }
            $banner = $this->bannerService->find($id);
            if (blank($banner)) {
                throw new Exception("Erro, banner selecionado não foi encontrado.", 1);
            }
            $variations = [1, 2, 3, 4];
            session()->flash('success', 'Banner atualizado com sucesso.');
            return view('admin.banner-order')->with(compact('banner', 'variations'));
        } catch (Exception $e) {
            session()->flash('errors', [$e->getMessage()]);
            return redirect()->route('admin.banners.index');
        }
        
    }

    public function updateVariation(Request $request)
    {
        try {
            $id = array_key_exists('id', $request->all()) ? $request->id : null;
            $variation = array_key_exists('variation', $request->all()) ? $request->variation : null;
            if (filled($id)) {
                $banner = $this->bannerService->find($id);
                if (empty($banner)) {
                    throw new Exception("Erro, banner não encontrado.", 1);
                }
            }
            $banner = $this->bannerService->update($banner, ['modelo' => $variation ?? 1]);
            if (blank($banner)) {
                throw new Exception("Erro na criação de um novo banner", 1);
            }
            session()->flash('success', 'Banner alterado com sucesso.');
        } catch (Exception $e) {
            session()->flash('errors', [$e->getMessage()]);
        }
        return redirect()->route('admin.banners.index');
    }

    public function store(StoreBannerRequest $request)
    {
        try {
            $banner = null;
            $id = array_key_exists('id', $request->all()) ? $request->id : null;
            if (filled($id)) {
                $banner = $this->bannerService->find($id);
                if (empty($banner)) {
                    throw new Exception("Erro, banner não encontrado.", 1);
                }
            }

            $data = [];
            $data['modelo'] = 1;
            $data['texto'] = $request->texto;
            $data['sub_texto'] = $request->sub_texto;
            $data['botao'] = $request->texto_botao ? 1 : 0;
            $data['texto_botao'] = $request->texto_botao;
            $data['link_botao'] = $request->link_botao;
            $data['ordem'] = array_key_exists('ordem', $request->all()) ? $request->ordem : $this->bannerService->all()->count() + 1;

            if ($request->hasFile('imagem') && $request->file('imagem')->isValid()) {
                $string = str_replace(' ', '-', $request->imagem->getClientOriginalName());
                $string = preg_replace('/[^A-Za-z0-9.-]/', '', $string);
                $path           = $string;
                $filename       = time() . $path;
                Image::make($request->file('imagem')->getRealPath())->orientate()->resize(1920, 500, function ($c) {
                    $c->aspectRatio();
                    $c->upsize();
                })->save(Banner::DIR_UPLOADS_IMAGES . '/' . $filename);
                $data['imagem'] = $filename;
            } elseif (array_key_exists('banner_imagem', $request->all())) {
                $data['imagem'] = $request->banner_imagem;
            }

            if (empty($banner)) {
                $banner = $this->bannerService->create($data);
            } else {
                $banner = $this->bannerService->update($banner, $data);
            }

            if (blank($banner)) {
                throw new Exception("Erro na criação de um novo banner", 1);
            }
            session()->flash('success', 'Banner criado com sucesso.');
        } catch (Exception $e) {
            session()->flash('errors', [$e->getMessage()]);
        }
        return redirect()->route('admin.banners.index');
    }

    public function destroy($id)
    {
        try {
            $banner = $this->bannerService->find($id);
            if (empty($banner)) {
                throw new Exception("Erro. Banner não encontrado.", 1);
            }
            $return = $this->bannerService->delete($banner);
            if (blank($return)) {
                throw new Exception("Não foi possivel deletar o post selecionado.", 1);
            }
            session()->flash('success', 'Banner deletado com sucesso.');
        } catch (Exception $e) {
            session()->flash('errors', [$e->getMessage()]);
        }
        return redirect()->route('admin.banners.index');
    }

    public function ordination(Request $request)
    {
        try {
            $order = array_key_exists('ordination', $request->all()) ? $request->ordination : null;
            if (blank($order)) {
                throw new Exception("Ocorreu um erro com a ordenação, tente mais tarde.", 1);
            }
            $order =  explode(',', $order);
            foreach ($order as $index => $id) {
                $positon = $index + 1;
                $banner = $this->bannerService->find($id);
                if (blank($banner)) {
                    throw new Exception("Não foi encontrado o banner para uma atualização", 1);
                }
                $this->bannerService->update($banner, ['ordem' => $positon]);
            }
            session()->flash('success', 'Ordenação alterada com sucesso');
        } catch (Exception $e) {
            session()->flash('errors', [$e->getMessage()]);
        }
        return redirect()->route('admin.banners.index');
    }
}
