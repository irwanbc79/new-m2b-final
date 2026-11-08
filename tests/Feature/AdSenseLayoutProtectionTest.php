<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdSenseLayoutProtectionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::fake(['*' => Http::response('', 200)]);
    }

    public function test_business_pages_are_free_from_adsense_script(): void
    {
        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertDontSee('pagead2.googlesyndication.com');

        $aboutResponse = $this->get('/tentang-kami');
        $aboutResponse->assertStatus(200);
        $aboutResponse->assertDontSee('pagead2.googlesyndication.com');

        $timResponse = $this->get('/tim');
        $timResponse->assertStatus(200);
        $timResponse->assertDontSee('pagead2.googlesyndication.com');

        $karirResponse = $this->get('/karir');
        $karirResponse->assertStatus(200);
        $karirResponse->assertDontSee('pagead2.googlesyndication.com');

        $privacyResponse = $this->get('/privacy-policy');
        $privacyResponse->assertStatus(200);
        $privacyResponse->assertDontSee('pagead2.googlesyndication.com');

        $kalkulatorResponse = $this->get('/blog/kalkulator-bea-masuk');
        $kalkulatorResponse->assertStatus(200);
        $kalkulatorResponse->assertDontSee('pagead2.googlesyndication.com');
    }

    public function test_blog_pages_load_adsense_script(): void
    {
        $blogResponse = $this->get('/blog');
        $blogResponse->assertStatus(200);
        $blogResponse->assertSee('pagead2.googlesyndication.com');

        Post::create([
            'title' => 'Artikel Uji AdSense',
            'slug' => 'test-article-adsense',
            'excerpt' => 'Ringkasan artikel uji.',
            'content' => '<h2>Bagian Uji</h2><p>Konten uji AdSense paragraf satu.</p><p>Konten uji paragraf dua.</p>',
            'meta_description' => 'Deskripsi artikel uji.',
            'category' => 'Ekspor',
            'lang' => 'id',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $articleResponse = $this->get('/blog/test-article-adsense');
        $articleResponse->assertStatus(200);
        $articleResponse->assertSee('pagead2.googlesyndication.com');
    }
}
