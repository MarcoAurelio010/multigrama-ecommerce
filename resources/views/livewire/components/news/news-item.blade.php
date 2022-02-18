<div>
    <a href="{{route('site.post.show',['id' => $post->id])}}">
        <article class="news__item">
            <div class="news__img__wrapper"><img class="news__img" src="{{asset(!blank($post->imagem)?'img/uploads/posts/'.$post->imagem:'img/uploads/posts/novidade_placeholder.jpg')}}" alt="Imagem da postagem do blog"></div>
            <div class="news__description">
                <h1 class="news__title">{{$post->titulo}}</h1>
                <p class="news__text">{!!shortString($post->conteudo)!!}</p>
                <time class="news__date" pubdate>{{formatDateWithoutTime($post->created_at)}}</time>
            </div>
        </article>
    </a>
</div>