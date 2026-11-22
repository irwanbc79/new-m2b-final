<?php

namespace Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class AdSenseBlockTest extends TestCase
{
    use RefreshDatabase;
    public function test_it_renders_a_configured_production_slot(): void
    {
        config()->set('app.env', 'production');
        config()->set('services.adsense.publisher_id', 'ca-pub-5616961797801657');
        config()->set('services.adsense.slot_in_content', '8299147673');

        $html = Blade::render('<x-adsense-block type="in_content" />');

        $this->assertStringContainsString('data-ad-slot="8299147673"', $html);
        $this->assertStringNotContainsString('0000000000', $html);
    }

    public function test_it_renders_above_fold_and_sidebar_slots_with_cls_guards(): void
    {
        config()->set('app.env', 'production');
        config()->set('services.adsense.publisher_id', 'ca-pub-5616961797801657');
        config()->set('services.adsense.slot_above_fold', '4457701474');
        config()->set('services.adsense.slot_sidebar', '4457701474');

        $htmlAbove = Blade::render('<x-adsense-block type="above_fold" />');
        $this->assertStringContainsString('data-ad-slot="4457701474"', $htmlAbove);
        $this->assertStringContainsString('min-height:250px', $htmlAbove);
        $this->assertStringContainsString('Iklan', $htmlAbove);

        $htmlSidebar = Blade::render('<x-adsense-block type="sidebar" />');
        $this->assertStringContainsString('data-ad-slot="4457701474"', $htmlSidebar);
        $this->assertStringContainsString('min-height:600px', $htmlSidebar);
        $this->assertStringContainsString('Iklan', $htmlSidebar);
    }

    public function test_ads_txt_endpoint_serves_valid_record(): void
    {
        $response = $this->get('/ads.txt');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/plain; charset=utf-8');
        $this->assertStringContainsString('google.com, pub-5616961797801657, DIRECT, f08c47fec0942fa0', $response->getContent());
    }

    public function test_business_pages_are_free_from_adsense_script(): void
    {
        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertDontSee('pagead2.googlesyndication.com');

        $aboutResponse = $this->get('/tentang-kami');
        $aboutResponse->assertStatus(200);
        $aboutResponse->assertDontSee('pagead2.googlesyndication.com');

        $karirResponse = $this->get('/karir');
        $karirResponse->assertStatus(200);
        $karirResponse->assertDontSee('pagead2.googlesyndication.com');

        $blogResponse = $this->get('/blog');
        $blogResponse->assertStatus(200);
        $blogResponse->assertSee('pagead2.googlesyndication.com');
    }
}
