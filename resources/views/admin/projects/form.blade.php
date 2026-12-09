@extends('layouts.admin-panel')
@section('title', $project->exists ? 'Ubah Portofolio' : 'Tambah Portofolio')
@section('page-heading', $project->exists ? 'Ubah Portofolio' : 'Tambah Portofolio')
@section('content')
<section class="admin-card"><form class="admin-form" action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
    @csrf @if ($project->exists) @method('PUT') @endif
    <div class="admin-field"><label for="title">Nama proyek</label><input id="title" name="title" value="{{ old('title', $project->title) }}" required>@error('title')<small>{{ $message }}</small>@enderror</div>
    <div class="admin-field"><label for="category">Kategori</label><input id="category" name="category" value="{{ old('category', $project->category) }}" required>@error('category')<small>{{ $message }}</small>@enderror</div>
    <div class="admin-field"><label for="client">Nama klien</label><input id="client" name="client" value="{{ old('client', $project->client) }}" required>@error('client')<small>{{ $message }}</small>@enderror</div>
    <div class="admin-field"><label for="year">Tahun</label><input id="year" type="number" name="year" value="{{ old('year', $project->year ?? now()->year) }}" required>@error('year')<small>{{ $message }}</small>@enderror</div>
    <div class="admin-field full"><label for="description">Deskripsi</label><textarea id="description" name="description" required>{{ old('description', $project->description) }}</textarea>@error('description')<small>{{ $message }}</small>@enderror</div>
    <div class="admin-field"><label for="color_from">Warna awal</label><input id="color_from" type="color" name="color_from" value="{{ old('color_from', $project->color_from ?: '#6366f1') }}" required>@error('color_from')<small>{{ $message }}</small>@enderror</div>
    <div class="admin-field"><label for="color_to">Warna akhir</label><input id="color_to" type="color" name="color_to" value="{{ old('color_to', $project->color_to ?: '#22d3ee') }}" required>@error('color_to')<small>{{ $message }}</small>@enderror</div>
    <div class="admin-field"><label for="image">Gambar (JPG, PNG, WEBP · maks. 5 MB)</label><input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp">@error('image')<small>{{ $message }}</small>@enderror</div>
    @if ($project->image_path)<div class="admin-field"><label>Gambar saat ini</label><img src="{{ asset('storage/' . $project->image_path) }}" alt="{{ $project->title }}" style="width:150px;border-radius:8px"></div>@endif
    <div class="admin-field full"><div><button class="admin-btn" type="submit">Simpan</button> <a class="admin-btn secondary" href="{{ route('admin.projects.index') }}">Batal</a></div></div>
</form></section>
@endsection
