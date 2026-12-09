<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pages_require_a_valid_manual_session(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.login'))->assertOk();

        $user = User::factory()->create(['password' => Hash::make('strong-password')]);

        $this->post(route('admin.login.store'), [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post(route('admin.login.store'), [
            'email' => $user->email,
            'password' => 'strong-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertSame($user->id, session('admin_user_id'));
        $this->get(route('admin.dashboard'))->assertOk();
        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertFalse(session()->has('admin_user_id'));
    }

    public function test_news_upload_validation_and_public_display_work(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $this->withSession(['admin_user_id' => $user->id]);

        $this->from(route('admin.articles.create'))
            ->post(route('admin.articles.store'), ['title' => ''])
            ->assertRedirect(route('admin.articles.create'))
            ->assertSessionHasErrors(['title', 'excerpt', 'body']);

        $this->post(route('admin.articles.store'), [
            'title' => 'Peluncuran layanan baru',
            'excerpt' => 'Layanan baru untuk pelanggan bisnis.',
            'body' => 'Informasi lengkap mengenai peluncuran layanan.',
            'is_published' => '1',
            'image' => UploadedFile::fake()->image('berita.jpg'),
        ])->assertRedirect(route('admin.articles.index'));

        $article = Article::firstOrFail();
        $this->assertSame('peluncuran-layanan-baru', $article->slug);
        $this->assertTrue($article->is_published);
        Storage::disk('public')->assertExists($article->image_path);
        $this->get(route('news.show', $article->slug))->assertOk()->assertSee($article->title);

        $this->put(route('admin.articles.update', $article), [
            'title' => 'Pembaruan jaringan MAXMEDIA',
            'excerpt' => 'Berita terbaru tentang jaringan.',
            'body' => 'Keterangan terbaru.',
            'is_published' => '1',
        ])->assertRedirect(route('admin.articles.index'));
        $this->assertDatabaseHas('articles', ['id' => $article->id, 'slug' => 'pembaruan-jaringan-maxmedia']);

        $this->delete(route('admin.articles.destroy', $article))->assertRedirect();
        Storage::disk('public')->assertMissing($article->image_path);
    }

    public function test_company_service_project_and_report_pages_work(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $this->withSession(['admin_user_id' => $user->id]);

        $this->get(route('admin.company.edit'))->assertOk();
        $this->put(route('admin.company.update'), [
            'name' => 'MAXMEDIA Networks',
            'tagline' => 'Internet and network solutions.',
            'about' => 'Perusahaan penyedia koneksi untuk bisnis.',
            'vision' => 'Menjadi mitra koneksi yang tepercaya.',
            'mission' => 'Memberikan jaringan stabil untuk semua pelanggan.',
            'email' => 'halo@example.test',
            'phone' => '+62 800 1234',
            'address' => 'Jakarta Selatan',
            'hours' => 'Senin–Jumat',
            'founded' => now()->year - 10,
            'stats_clients' => 120,
            'stats_satisfaction' => 98,
        ])->assertRedirect(route('admin.company.edit'));

        $this->post(route('admin.services.store'), [
            'title' => 'Internet Dedicated',
            'icon' => 'speedometer',
            'description' => 'Koneksi stabil khusus bisnis.',
            'features' => "SLA 99.5%\nDukungan 24 jam",
            'sort' => 1,
        ])->assertRedirect(route('admin.services.index'));
        $service = Service::firstOrFail();
        $this->assertSame(['SLA 99.5%', 'Dukungan 24 jam'], $service->features);
        $this->put(route('admin.services.update', $service), [
            'title' => 'Internet Dedicated Bisnis',
            'icon' => 'speedometer',
            'description' => 'Layanan bandwidth khusus.',
            'features' => 'SLA 99.9%',
            'sort' => 1,
        ])->assertRedirect(route('admin.services.index'));
        $this->assertDatabaseHas('services', ['id' => $service->id, 'title' => 'Internet Dedicated Bisnis']);

        $this->post(route('admin.projects.store'), [
            'title' => 'Koneksi kantor cabang',
            'category' => 'Jaringan Antar Kantor',
            'client' => 'PT Contoh',
            'year' => now()->year,
            'description' => 'Pemasangan jaringan untuk kantor cabang.',
            'color_from' => '#123456',
            'color_to' => '#abcdef',
            'image' => UploadedFile::fake()->image('proyek.png'),
        ])->assertRedirect(route('admin.projects.index'));

        $project = Project::firstOrFail();
        Storage::disk('public')->assertExists($project->image_path);
        $this->get(route('portfolio'))->assertOk()->assertSee($project->title);
        $this->get(route('admin.projects.report'))->assertOk()->assertSee('Cetak')->assertSee($project->title);
        $pdfResponse = $this->get(route('admin.projects.report.download'));
        $pdfResponse->assertOk();
        $this->assertSame('application/pdf', $pdfResponse->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF', $pdfResponse->getContent());

        $this->put(route('admin.projects.update', $project), [
            'title' => 'Koneksi kantor pusat',
            'category' => 'Jaringan Antar Kantor',
            'client' => 'PT Contoh',
            'year' => now()->year,
            'description' => 'Jaringan kantor pusat dan cabang.',
            'color_from' => '#123456',
            'color_to' => '#abcdef',
        ])->assertRedirect(route('admin.projects.index'));
        $this->assertDatabaseHas('projects', ['id' => $project->id, 'title' => 'Koneksi kantor pusat']);
        $this->delete(route('admin.projects.destroy', $project))->assertRedirect();
        Storage::disk('public')->assertMissing($project->image_path);

        $this->delete(route('admin.services.destroy', $service))->assertRedirect();
        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }
}
