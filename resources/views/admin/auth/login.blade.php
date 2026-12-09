@extends('layouts.admin')

@section('title', 'Masuk Admin')

@section('body')
<main class="admin-login">
    <section class="admin-card">
        <h1>Masuk admin</h1>
        <p>Kelola konten website {{ config('company.name') }}.</p>
        @if (session('status'))<div class="admin-alert">{{ session('status') }}</div>@endif
        @if ($errors->any())<div class="admin-alert admin-error">{{ $errors->first() }}</div>@endif
        @if (app()->environment('local') && config('admin.demo_credentials_visible') && config('admin.demo_email') && config('admin.demo_password'))
            <div class="demo-account" role="note" aria-label="Kredensial akun admin demo">
                <p class="demo-account-title">Akun demo (lokal)</p>
                <div class="demo-account-row"><span>Email: <code>{{ config('admin.demo_email') }}</code></span><button class="demo-copy" type="button" data-copy="{{ config('admin.demo_email') }}">Salin email</button></div>
                <div class="demo-account-row"><span>Password: <code>{{ config('admin.demo_password') }}</code></span><button class="demo-copy" type="button" data-copy="{{ config('admin.demo_password') }}">Salin password</button></div>
            </div>
        @endif
        <form class="admin-form" action="{{ route('admin.login.store') }}" method="POST">
            @csrf
            <div class="admin-field"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">@error('email')<small>{{ $message }}</small>@enderror</div>
            <div class="admin-field"><label for="password">Password</label><input id="password" type="password" name="password" required autocomplete="current-password">@error('password')<small>{{ $message }}</small>@enderror</div>
            <button class="admin-btn" type="submit">Masuk</button>
        </form>
        <p style="margin:22px 0 0"><a href="{{ route('home') }}">← Kembali ke website</a></p>
    </section>
</main>
@if (app()->environment('local') && config('admin.demo_credentials_visible'))
    <script>
        document.querySelectorAll('[data-copy]').forEach((button) => {
            button.addEventListener('click', async () => {
                const originalLabel = button.textContent;

                try {
                    await navigator.clipboard.writeText(button.dataset.copy);
                    button.textContent = 'Tersalin';
                } catch {
                    button.textContent = 'Gagal menyalin';
                }

                window.setTimeout(() => {
                    button.textContent = originalLabel;
                }, 1600);
            });
        });
    </script>
@endif
@endsection
