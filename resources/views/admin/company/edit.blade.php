@extends('layouts.admin-panel')
@section('title', 'Profil Perusahaan')
@section('page-heading', 'Profil Perusahaan')
@section('content')
<section class="admin-card"><form class="admin-form" action="{{ route('admin.company.update') }}" method="POST">
    @csrf @method('PUT')
    @foreach (['name' => 'Nama perusahaan', 'tagline' => 'Tagline', 'email' => 'Email', 'phone' => 'Telepon', 'hours' => 'Jam kerja'] as $field => $label)<div class="admin-field"><label for="{{ $field }}">{{ $label }}</label><input id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $profile->$field) }}" required>@error($field)<small>{{ $message }}</small>@enderror</div>@endforeach
    @foreach (['about' => 'Tentang perusahaan', 'vision' => 'Visi', 'mission' => 'Misi', 'address' => 'Alamat'] as $field => $label)<div class="admin-field full"><label for="{{ $field }}">{{ $label }}</label><textarea id="{{ $field }}" name="{{ $field }}" required>{{ old($field, $profile->$field) }}</textarea>@error($field)<small>{{ $message }}</small>@enderror</div>@endforeach
    <div class="admin-field"><label for="founded">Tahun berdiri</label><input id="founded" type="number" name="founded" value="{{ old('founded', $profile->founded) }}" required>@error('founded')<small>{{ $message }}</small>@enderror</div>
    <div class="admin-field"><label for="stats_clients">Jumlah klien</label><input id="stats_clients" type="number" min="0" name="stats_clients" value="{{ old('stats_clients', $profile->stats_clients) }}" required>@error('stats_clients')<small>{{ $message }}</small>@enderror</div>
    <div class="admin-field"><label for="stats_satisfaction">Kepuasan (%)</label><input id="stats_satisfaction" type="number" min="0" max="100" name="stats_satisfaction" value="{{ old('stats_satisfaction', $profile->stats_satisfaction) }}" required>@error('stats_satisfaction')<small>{{ $message }}</small>@enderror</div>
    <div class="admin-field full"><button class="admin-btn" type="submit">Simpan profil</button></div>
</form></section>
@endsection
