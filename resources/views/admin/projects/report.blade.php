@extends('layouts.admin')
@section('title', 'Laporan Portofolio')
@section('body')
<main class="admin-report"><div class="admin-report-actions no-print"><a class="admin-btn secondary" href="{{ route('admin.projects.index') }}">Kembali</a><a class="admin-btn secondary" href="{{ route('admin.projects.report.download') }}">Unduh PDF</a><button class="admin-btn" type="button" onclick="window.print()">Cetak</button></div>
    <h1>Laporan Portofolio {{ config('company.name') }}</h1><p>Dicetak {{ now()->format('d M Y H:i') }}</p>
    <table><thead><tr><th>No.</th><th>Nama proyek</th><th>Kategori</th><th>Klien</th><th>Tahun</th><th>Deskripsi</th></tr></thead><tbody>@forelse ($projects as $index => $project)<tr><td>{{ $index + 1 }}</td><td>{{ $project->title }}</td><td>{{ $project->category }}</td><td>{{ $project->client }}</td><td>{{ $project->year }}</td><td>{{ $project->description }}</td></tr>@empty<tr><td colspan="6">Belum ada data.</td></tr>@endforelse</tbody></table>
</main>
@endsection
