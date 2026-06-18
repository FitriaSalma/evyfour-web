{{-- <h2>Article</h2>
<div class="mt-3">
    @foreach ($articles as $article)
        <p><a href="/article/{{ $article->slug }}">{{ $article->title }}</a></p>
    @endforeach
</div>
<hr> --}}
<div id="video" class="mb-4">
    <h2 class="text-center mb-3">VIDEO</h2>
    @foreach ($varticles as $varticle)
      @if ($varticle->video != null)
      <div class="m-2 rounded"> 
        <iframe controls width="100%" height="200" src="https://www.youtube.com/embed/{{ $varticle->video }}" frameborder="0"></iframe>
      </div>
      @endif
    @endforeach
    <hr>
</div>