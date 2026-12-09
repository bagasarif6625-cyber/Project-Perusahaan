@extends('layouts.admin-panel')
@section('title', 'Kelola Portofolio')
@section('page-heading', 'Kelola Portofolio')
@section('content')
<section class="admin-panel"><div class="admin-actions"><h2>Portofolio proyek</h2><div><a class="admin-btn secondary" href="{{ route('admin.projects.report') }}" target="_blank" rel="noopener">Pratinjau / Cetak</a> <a class="admin-btn secondary" href="{{ route('admin.projects.report.download') }}">Unduh PDF</a> <a class="admin-btn" href="{{ route('admin.projects.create') }}">Tambah proyek</a></div></div>
<div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Nama proyek</th><th>Kategori</th><th>Klien</th><th>Tahun</th><th>Aksi</th></tr></thead><tbody>@forelse ($projects as $project)<tr><td>{{ $project->title }}</td><td>{{ $project->category }}</td><td>{{ $project->client }}</td><td>{{ $project->year }}</td><td><a class="admin-btn secondary" href="{{ route('admin.projects.edit', $project) }}">Edit</a> <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Hapus proyek ini?')">@csrf @method('DELETE')<button class="admin-btn danger" type="submit">Hapus</button></form></td></tr>@empty<tr><td colspan="5">Belum ada portofolio.</td></tr>@endforelse</tbody></table></div><div class="admin-pagination">{{ $projects->links() }}</div>
</section>
@endsection
