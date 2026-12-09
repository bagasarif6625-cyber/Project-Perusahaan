@extends('layouts.admin')

@section('body')
<div class="admin-shell">
    <aside class="admin-side"><div class="admin-brand">{{ config('company.name') }} · Admin</div><nav>
        <a href="{{ route('admin.dashboard') }}">Dashboard</a><a href="{{ route('admin.articles.index') }}">Berita</a><a href="{{ route('admin.company.edit') }}">Profil Perusahaan</a><a href="{{ route('admin.services.index') }}">Layanan</a><a href="{{ route('admin.projects.index') }}">Portofolio</a><a href="{{ route('news.index') }}" target="_blank">Lihat Website</a>
    </nav></aside>
    <main class="admin-main"><header class="admin-top"><h1>@yield('page-heading', 'Admin')</h1><div class="admin-user"><span>{{ $adminUser->name }}</span><form action="{{ route('admin.logout') }}" method="POST">@csrf<button class="admin-btn secondary" type="submit">Keluar</button></form></div></header>
        <div class="admin-content">
            @if (session('status'))<div class="admin-alert">{{ session('status') }}</div>@endif
            @if ($errors->any())<div class="admin-alert admin-error">Periksa kembali data yang dimasukkan.</div>@endif
            @yield('content')
        </div>
    </main>
</div>
@endsection
