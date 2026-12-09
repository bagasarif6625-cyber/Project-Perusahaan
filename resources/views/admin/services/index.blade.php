@extends('layouts.admin-panel')
@section('title', 'Kelola Layanan')
@section('page-heading', 'Kelola Layanan')
@section('content')
<section class="admin-panel"><div class="admin-actions"><h2>Produk dan layanan</h2><a class="admin-btn" href="{{ route('admin.services.create') }}">Tambah layanan</a></div>
<div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Urutan</th><th>Nama</th><th>Ikon</th><th>Aksi</th></tr></thead><tbody>@forelse ($services as $service)<tr><td>{{ $service->sort }}</td><td>{{ $service->title }}</td><td>{{ $service->icon }}</td><td><a class="admin-btn secondary" href="{{ route('admin.services.edit', $service) }}">Edit</a> <form action="{{ route('admin.services.destroy', $service) }}" method="POST" onsubmit="return confirm('Hapus layanan ini?')">@csrf @method('DELETE')<button class="admin-btn danger" type="submit">Hapus</button></form></td></tr>@empty<tr><td colspan="4">Belum ada layanan.</td></tr>@endforelse</tbody></table></div><div class="admin-pagination">{{ $services->links() }}</div>
</section>
@endsection
