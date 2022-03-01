<?php

namespace App\Services;

use App\Models\Post;
use App\Repositories\PostRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class PostService extends AbstractService
{
    /** @var PostRepository */
    public $postRepository;

    /**
     * PostService constructor
     * @param PostRepository
     */
    public function __construct(PostRepository $postRepository)
    {
        $this->postRepository = $postRepository;
        parent::__construct($postRepository);
    }

    /**
     * @return Collection
     */
    public function all()
    {
        return $this->postRepository->all();
    }

    /**
     * @param string $field
     * @param string $order
     * @param bool $returnBuilder
     * @param Builder $queryBuilder
     * @return Builder
     */
    public function orderBy(string $field, string $order = 'asc', bool $returnBuilder = false, Builder $queryBuilder = null)
    {
        return $this->postRepository->orderBy($field, $order, $returnBuilder, $queryBuilder);
    }

    /**
     * @param int $limit
     * @param Builder $queryBuilder
     * @return Collection|Builder
     */
    public function limit(int $limit, bool $returnBuilder = false, $queryBuilder = null)
    {
        return $this->postRepository->limit($limit, $returnBuilder, $queryBuilder);
    }

    /**
     * @param Builder $queryBuilder
     * @return Collection
     */
    public function getQuery(Builder $queryBuilder)
    {
        return $this->postRepository->getQuery($queryBuilder);
    }

    /**
     * @param int $id
     * @param bool $returnBuilder
     * @param Builder|null $queryBuilder
     * @return Collection|Builder
     */
    public function whereIdNot($id, bool $returnBuilder = false, $queryBuilder = null)
    {
        return $this->postRepository->whereIdNot($id, $returnBuilder, $queryBuilder);
    }

    /**
     * @param int $itemsPerPage
     * @param Builder $queryBuilder
     * @return LengthAwarePaginator
     */
    public function paginate($itemsPerPage, $queryBuilder = null)
    {
        return $this->postRepository->paginate($itemsPerPage, $queryBuilder);
    }

    /**
     * @param Model|int $model
     */
    public function delete($post)
    {
        if (is_int($post)) {
            $post = $this->find($post);
        }
        if (blank($post)) {
            return null;
        }
        if (filled($post->imagem)) {
            /** @var Post $post */
            $path = $post::DIR_UPLOADS_IMAGES . '/' . $post->imagem;
            if (file_exists($path)) {
                unlink($path);
            }
        }
        return parent::delete($post);
    }

    /**
     * @param Model|int $model
     */
    public function update($post, $data)
    {
        if (is_int($post)) {
            $post = $this->find($post);
        }
        if (blank($post)) {
            return null;
        }
        if (isset($data['imagem']) && $data['imagem'] !== null && filled($post->imagem)) {
            if($post->imagem !== $data['imagem']){
                /** @var Post $post */
                $path = $post::DIR_UPLOADS_IMAGES . '/' . $post->imagem;
                if (file_exists($path)) {
                    unlink($path);
                }
            }
        }
        return parent::update($post, $data);
    }
}
