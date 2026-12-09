@extends('layouts.admin-panel')

@section('title', 'Dashboard')

@section('page-heading', 'Dashboard')

@section('content')
        <div class="admin-stats">@foreach (['articles' => 'Berita', 'projects' => 'Portofolio', 'services' => 'Layanan', 'messages' => 'Pesan masuk'] as $key => $label)<div class="admin-card admin-stat"><span>{{ $label }}</span><strong>{{ $counts[$key] }}</strong></div>@endforeach</div>
        <section class="admin-panel"><div class="admin-actions"><h2>Berita terbaru</h2><a class="admin-btn" href="{{ route('admin.articles.create') }}">Tambah berita</a></div>
            <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Judul</th><th>Status</th><th>Tanggal</th></tr></thead><tbody>@forelse ($latestArticles as $article)<tr><td>{{ $article->title }}</td><td>{{ $article->is_published ? 'Terbit' : 'Draft' }}</td><td>{{ $article->updated_at->format('d M Y') }}</td></tr>@empty<tr><td colspan="3">Belum ada berita.</td></tr>@endforelse</tbody></table></div>
        </section>
@endsection
