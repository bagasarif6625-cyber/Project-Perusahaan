@extends('layouts.app')

@section('title', $article->title)

@section('content')
<section class="page-hero"><div class="container"><span class="eyebrow">Berita · {{ $article->published_at?->format('d M Y') }}</span><h1>{{ $article->title }}</h1><p class="lead">{{ $article->excerpt }}</p></div></section>
<section class="section"><article class="container narrow">
    @if ($article->image_path)<img src="{{ asset('storage/' . $article->image_path) }}" alt="{{ $article->title }}" style="width:100%;max-height:440px;object-fit:cover;border-radius:18px;margin-bottom:2rem">@endif
    <div class="prose">{!! nl2br(e($article->body)) !!}</div>
</article></section>
@endsection
