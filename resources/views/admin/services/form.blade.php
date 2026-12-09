@extends('layouts.admin-panel')
@section('title', $service->exists ? 'Ubah Layanan' : 'Tambah Layanan')
@section('page-heading', $service->exists ? 'Ubah Layanan' : 'Tambah Layanan')
@section('content')
<section class="admin-card"><form class="admin-form" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" method="POST">
    @csrf @if ($service->exists) @method('PUT') @endif
    <div class="admin-field"><label for="title">Nama layanan</label><input id="title" name="title" value="{{ old('title', $service->title) }}" required>@error('title')<small>{{ $message }}</small>@enderror</div>
    <div class="admin-field"><label for="icon">Nama ikon</label><input id="icon" name="icon" value="{{ old('icon', $service->icon ?: 'code') }}" required>@error('icon')<small>{{ $message }}</small>@enderror</div>
    <div class="admin-field full"><label for="description">Deskripsi</label><textarea id="description" name="description" required>{{ old('description', $service->description) }}</textarea>@error('description')<small>{{ $message }}</small>@enderror</div>
    <div class="admin-field full"><label for="features">Fitur (satu fitur per baris)</label><textarea id="features" name="features">{{ old('features', implode("\n", $service->features ?? [])) }}</textarea>@error('features')<small>{{ $message }}</small>@enderror</div>
    <div class="admin-field"><label for="sort">Urutan tampil</label><input id="sort" type="number" min="0" name="sort" value="{{ old('sort', $service->sort ?? 0) }}" required>@error('sort')<small>{{ $message }}</small>@enderror</div>
    <div class="admin-field full"><div><button class="admin-btn" type="submit">Simpan</button> <a class="admin-btn secondary" href="{{ route('admin.services.index') }}">Batal</a></div></div>
</form></section>
@endsection
