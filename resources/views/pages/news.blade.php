@extends('layouts.app')

@section('title', 'Berita')

@section('content')
<section class="page-hero"><div class="container"><span class="eyebrow">Berita</span><h1>Kabar terbaru {{ config('company.name') }}</h1><p class="lead">Informasi dan artikel seputar layanan serta kegiatan kami.</p></div></section>
<section class="section"><div class="container card-grid">
    @forelse ($articles as $article)
        <article class="project-card">
            @if ($article->image_path)<img src="{{ asset('storage/' . $article->image_path) }}" alt="{{ $article->title }}" style="width:100%;height:200px;object-fit:cover">@endif
            <div class="project-body"><div class="project-meta">{{ $article->published_at?->format('d M Y') }}</div><h3>{{ $article->title }}</h3><p>{{ $article->excerpt }}</p><a class="link-arrow" href="{{ route('news.show', $article->slug) }}">Baca selengkapnya</a></div>
        </article>
    @empty
        <p>Belum ada berita yang diterbitkan.</p>
    @endforelse
</div><div class="container section-more">{{ $articles->links() }}</div></section>
@endsection
