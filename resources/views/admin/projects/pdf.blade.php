<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 26px; }
        body { color: #17211c; font-family: DejaVu Sans, sans-serif; font-size: 10px; }
        h1 { margin: 0 0 8px; text-align: center; font-size: 18px; }
        p { margin: 0 0 18px; text-align: center; color: #526056; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 7px; border: 1px solid #98a59a; text-align: left; vertical-align: top; }
        th { background: #e8f0e9; }
    </style>
</head>
<body>
    <h1>Laporan Portofolio {{ config('company.name') }}</h1>
    <p>Dicetak {{ now()->format('d M Y H:i') }}</p>
    <table>
        <thead><tr><th>No.</th><th>Nama proyek</th><th>Kategori</th><th>Klien</th><th>Tahun</th><th>Deskripsi</th></tr></thead>
        <tbody>
            @forelse ($projects as $index => $project)
                <tr><td>{{ $index + 1 }}</td><td>{{ $project->title }}</td><td>{{ $project->category }}</td><td>{{ $project->client }}</td><td>{{ $project->year }}</td><td>{{ $project->description }}</td></tr>
            @empty
                <tr><td colspan="6">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
