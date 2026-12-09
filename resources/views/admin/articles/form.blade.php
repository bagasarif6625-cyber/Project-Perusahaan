@extends('layouts.admin-panel')
@section('title', $article->exists ? 'Ubah Berita' : 'Tambah Berita')
@section('page-heading', $article->exists ? 'Ubah Berita' : 'Tambah Berita')
@section('content')
<section class="admin-card"><form class="admin-form" action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
    @csrf @if ($article->exists) @method('PUT') @endif
    <div class="admin-field full"><label for="title">Judul</label><input id="title" name="title" value="{{ old('title', $article->title) }}" required maxlength="255">@error('title')<small>{{ $message }}</small>@enderror</div>
    <div class="admin-field full"><label for="excerpt">Ringkasan</label><textarea id="excerpt" name="excerpt" maxlength="255" required>{{ old('excerpt', $article->excerpt) }}</textarea>@error('excerpt')<small>{{ $message }}</small>@enderror</div>
    <div class="admin-field full"><label for="body">Isi berita</label><textarea id="body" name="body" required>{{ old('body', $article->body) }}</textarea>@error('body')<small>{{ $message }}</small>@enderror</div>
    <div class="admin-field"><label for="image">Gambar (JPG, PNG, WEBP · maks. 5 MB)</label><input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp">@error('image')<small>{{ $message }}</small>@enderror</div>
    @if ($article->image_path)<div class="admin-field"><label>Gambar saat ini</label><img src="{{ asset('storage/' . $article->image_path) }}" alt="{{ $article->title }}" style="width:150px;border-radius:8px"></div>@endif
    <label class="admin-check full"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $article->is_published))> Terbitkan berita</label>
    <div class="admin-field full"><div><button class="admin-btn" type="submit">Simpan</button> <a class="admin-btn secondary" href="{{ route('admin.articles.index') }}">Batal</a></div></div>
</form></section>
@endsection
