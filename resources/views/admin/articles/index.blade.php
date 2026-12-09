@extends('layouts.admin-panel')
@section('title', 'Kelola Berita')
@section('page-heading', 'Kelola Berita')
@section('content')
<section class="admin-panel"><div class="admin-actions"><h2>Daftar berita</h2><a class="admin-btn" href="{{ route('admin.articles.create') }}">Tambah berita</a></div>
    <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Judul</th><th>Status</th><th>Diterbitkan</th><th>Aksi</th></tr></thead><tbody>
        @forelse ($articles as $article)<tr><td>{{ $article->title }}</td><td>{{ $article->is_published ? 'Terbit' : 'Draft' }}</td><td>{{ $article->published_at?->format('d M Y') ?? '—' }}</td><td><a class="admin-btn secondary" href="{{ route('admin.articles.edit', $article) }}">Edit</a> <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" onsubmit="return confirm('Hapus berita ini?')">@csrf @method('DELETE')<button class="admin-btn danger" type="submit">Hapus</button></form></td></tr>@empty<tr><td colspan="4">Belum ada berita.</td></tr>@endforelse
    </tbody></table></div><div class="admin-pagination">{{ $articles->links() }}</div>
</section>
@endsection
