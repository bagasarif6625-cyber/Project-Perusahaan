<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Kapan Bisnis Membutuhkan Internet Dedicated?',
                'slug' => 'kapan-bisnis-membutuhkan-internet-dedicated',
                'excerpt' => 'Kenali tanda-tanda bahwa koneksi khusus dapat membantu operasional bisnis berjalan lebih stabil.',
                'body' => "Koneksi internet menjadi bagian penting dari kegiatan bisnis sehari-hari. Video conference, aplikasi berbasis cloud, transaksi digital, dan komunikasi antar kantor membutuhkan jaringan yang dapat diandalkan.\n\nInternet dedicated dapat dipertimbangkan ketika koneksi dipakai banyak pengguna sekaligus, dibutuhkan untuk layanan yang berjalan sepanjang hari, atau ketika kestabilan koneksi menjadi kebutuhan utama. Kapasitas dan dukungan teknis sebaiknya disesuaikan dengan kondisi serta kebutuhan tiap lokasi.\n\nSebelum memilih layanan, catat jumlah pengguna, aplikasi yang digunakan, jam sibuk, dan rencana pertumbuhan bisnis. Informasi ini membantu tim teknis menyarankan kapasitas yang lebih tepat.",
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Cara Menyiapkan Jaringan untuk Banyak Pengguna',
                'slug' => 'cara-menyiapkan-jaringan-untuk-banyak-pengguna',
                'excerpt' => 'Beberapa langkah sederhana untuk membantu jaringan kantor tetap nyaman digunakan saat aktivitas sedang padat.',
                'body' => "Pertumbuhan jumlah pengguna biasanya diikuti bertambahnya perangkat dan aplikasi yang mengakses internet. Karena itu, perencanaan jaringan perlu dimulai dengan memahami pola pemakaian, bukan hanya melihat angka kecepatan.\n\nKelompokkan aplikasi penting, periksa jangkauan Wi-Fi di area kerja, dan pastikan perangkat jaringan mendapat pembaruan serta konfigurasi yang sesuai. Pemantauan berkala juga membantu menemukan titik yang sering mengalami kepadatan.\n\nJika kantor memiliki beberapa lokasi, pertimbangkan bagaimana tiap lokasi akan terhubung dan bagaimana koneksi cadangan disiapkan. Rencana yang jelas membuat pengembangan jaringan lebih mudah ketika kebutuhan bertambah.",
                'is_published' => true,
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Checklist Memilih Layanan Internet untuk Kantor',
                'slug' => 'checklist-memilih-layanan-internet-untuk-kantor',
                'excerpt' => 'Gunakan checklist ini untuk membandingkan kapasitas, dukungan, cakupan, dan kebutuhan jaringan kantor.',
                'body' => "Sebelum memilih layanan internet untuk kantor, siapkan gambaran jumlah pengguna dan perangkat yang aktif. Perhatikan juga aplikasi utama, kebutuhan rapat daring, pertukaran file, serta jam operasional.\n\nTanyakan kapasitas yang tersedia di alamat kantor, pilihan tingkat layanan, proses penanganan gangguan, dan dukungan teknis yang disediakan. Untuk perusahaan dengan beberapa cabang, pastikan kebutuhan koneksi antar lokasi ikut dibahas.\n\nTerakhir, sesuaikan pilihan dengan anggaran dan rencana pertumbuhan. Evaluasi pemakaian secara berkala agar kapasitas jaringan tetap sejalan dengan kebutuhan bisnis.",
                'is_published' => true,
                'published_at' => now()->subDays(9),
            ],
        ];

        foreach ($articles as $article) {
            Article::firstOrCreate(['slug' => $article['slug']], $article);
        }
    }
}
