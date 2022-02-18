<?php

namespace App\Http\Livewire\Components\News;

use App\Models\Post;
use Livewire\Component;

class NewsItem extends Component
{
    /** @var Post */
    public Post $post;

    public function render()
    {
        return view('livewire.components.news.news-item');
    }
}
