<?php

namespace App\Services;

use App\Repositories\BannerRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class BannerService extends AbstractService
{
    /** @var BannerRepository */
    public $bannerRepository;

    /**
     * BannerService constructor
     * @param BannerRepository
     */
    public function __construct(BannerRepository $bannerRepository)
    {
        $this->bannerRepository = $bannerRepository;
        parent::__construct($bannerRepository);
    }

    /**
     * @return Collection
     */
    public function all()
    {
        return $this->bannerRepository->all();
    }

    /**
     * @param string $field
     * @param string $order
     * @return Builder
     */
    public function orderBy(string $field, string $order = 'asc', bool $returnBuilder = false, Builder $queryBuilder = null)
    {
        return $this->bannerRepository->orderBy($field, $order, $queryBuilder, $returnBuilder);
    }

    /**
     * @param Model|int $model
     */
    public function delete($banner)
    {
        if (is_int($banner)) {
            $banner = $this->find($banner);
        }
        if (blank($banner)) {
            return null;
        }
        if (filled($banner->imagem)) {
            /** @var Banner $banner */
            $path = $banner::DIR_UPLOADS_IMAGES . '/' . $banner->imagem;
            if (file_exists($path)) {
                unlink($path);
            }
        }
        return parent::delete($banner);
    }

    /**
     * @param Model|int $model
     */
    public function update($banner, $data)
    {
        if (is_int($banner)) {
            $banner = $this->find($banner);
        }
        if (blank($banner)) {
            return null;
        }
        if (isset($data['imagem']) && $data['imagem'] !== null && filled($banner->imagem)) {
            if($banner->imagem !== $data['imagem']){
                /** @var Banner $banner */
                $path = $banner::DIR_UPLOADS_IMAGES . '/' . $banner->imagem;
                if (file_exists($path)) {
                    unlink($path);
                }
            }
        }
        return parent::update($banner, $data);
    }
}
