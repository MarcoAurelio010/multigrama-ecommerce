<div>
    <div class="row">
        @foreach ($posts as $post)
            <div class="col-lg-4">
                <livewire:components.news.news-item :post="$post" :key="$post->id" /> 
            </div>
        @endforeach
    </div>
    {{ $paginatePosts ? $posts->links() : "" }}
</div>
