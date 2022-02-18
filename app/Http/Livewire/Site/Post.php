<?php

namespace App\Http\Livewire\Site;

use App\Models\Post as ModelsPost;
use App\Services\PostService;
use Livewire\Component;

class Post extends Component
{
    /** @var ModelsPost */
    public ModelsPost $post;

    public function mount($id, PostService $postService)
    {
        $post = $postService->find($id);
        if (!$post) {
            session()->flash('errors', ['Novidade não encontrada.']);
            return redirect()->back();
        }
        $this->post = $post;
    }

    public function render()
    {
        return view('livewire.site.post');
    }
}
