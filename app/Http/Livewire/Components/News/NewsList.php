<?php

namespace App\Http\Livewire\Components\News;

use App\Models\Post;
use App\Services\PostService;
use Livewire\Component;
use Livewire\WithPagination;

class NewsList extends Component
{
    use WithPagination;

    /** @var int */
    public $limit;

    /** @var bool */
    public $paginatePosts = false;

    /** @var int */
    public $idPostInView;

    protected $paginationTheme = 'bootstrap';

    public function render(PostService $postService)
    {
        $queryBuilder = $postService->orderBy(Post::SORT_BY_RECENT, 'desc', true);
        if ($this->idPostInView) {
            $queryBuilder = $postService->whereIdNot($this->idPostInView, true, $queryBuilder);
        }
        if ($this->limit) {
            $queryBuilder = $postService->limit($this->limit, true, $queryBuilder);
        }
        if ($this->paginatePosts) {
            $posts = $postService->paginate(config('app.post_per_page'), $queryBuilder);
        } else {
            $posts = $postService->getQuery($queryBuilder);
        }
        return view('livewire.components.news.news-list', ['posts' => $posts]);
    }
}
