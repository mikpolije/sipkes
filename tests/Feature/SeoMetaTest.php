<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Gallery;
use App\Models\SiteSetting;
use App\Support\RichText;
use App\Support\Seo;
use Database\Seeders\SipKesDatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

/** Favicon, meta description (dari Isi), dan OG image (dari nama file di database). */
class SeoMetaTest extends TestCase
{
    use RefreshDatabase;

    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

    private array $tempFiles = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SipKesDatabaseSeeder::class);
    }

    protected function tearDown(): void
    {
        foreach ($this->tempFiles as $file) {
            File::delete($file);
        }
        parent::tearDown();
    }

    private function storeImage(string $path): void
    {
        $file = storage_path('app/public/' . $path);
        File::ensureDirectoryExists(dirname($file));
        File::put($file, base64_decode(self::PNG));
        $this->tempFiles[] = $file;
    }

    private function onlyOnce(string $html, string $needle): void
    {
        $this->assertSame(1, substr_count($html, $needle), "Tag {$needle} harus muncul tepat satu kali.");
    }

    public function test_favicon_files_exist_and_are_linked_on_every_layout(): void
    {
        foreach (['favicon.ico', 'favicon-32x32.png', 'favicon-16x16.png', 'apple-touch-icon.png', 'site.webmanifest', Seo::DEFAULT_IMAGE] as $file) {
            $this->assertFileExists(public_path($file));
            $this->assertGreaterThan(0, filesize(public_path($file)), $file);
        }

        $article = Article::published()->firstOrFail();
        foreach (['/', '/artikel', '/artikel/' . $article->slug, '/berita', route('admin.login', [], false)] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertStringContainsString('<link rel="icon" href="' . asset('favicon.ico'), $html, $url);
            $this->assertStringContainsString('rel="apple-touch-icon"', $html, $url);
        }
    }

    public function test_article_meta_description_comes_from_content_not_excerpt(): void
    {
        $article = Article::published()->firstOrFail();
        $article->update([
            'excerpt' => 'Ringkasan khusus kartu yang tidak boleh menjadi meta.',
            'content' => '<h2>Pendahuluan</h2><p>Isi artikel <strong>lengkap</strong> tentang rekam medis elektronik.</p>',
        ]);

        $expected = 'Pendahuluan Isi artikel lengkap tentang rekam medis elektronik.';
        $this->assertSame($expected, $article->fresh()->meta_description_text);

        $html = $this->get('/artikel/' . $article->slug)->assertOk()->getContent();
        $this->assertStringContainsString('<meta name="description" content="' . e($expected) . '">', $html);
        $this->assertStringContainsString('<meta property="og:description" content="' . e($expected) . '">', $html);
        $this->assertStringContainsString('<meta name="twitter:description" content="' . e($expected) . '">', $html);
        $this->assertStringNotContainsString('content="Ringkasan khusus kartu', $html);
        $this->onlyOnce($html, '<meta name="description"');
        $this->onlyOnce($html, '<meta property="og:description"');
        $this->onlyOnce($html, '<meta property="og:image"');
    }

    public function test_long_article_content_is_cut_to_160_characters(): void
    {
        $article = Article::published()->firstOrFail();
        $article->update(['content' => '<p>' . str_repeat('rekam medis elektronik ', 40) . '</p>']);

        $this->assertLessThanOrEqual(160, mb_strlen($article->fresh()->meta_description_text));
        $this->assertStringEndsWith('…', $article->fresh()->meta_description_text);
    }

    public function test_article_og_image_uses_cover_file_name_from_database(): void
    {
        $this->storeImage('articles/og-cover-test.png');
        $article = Article::published()->firstOrFail();
        $article->update(['cover_image' => 'articles/og-cover-test.png']);

        $html = $this->get('/artikel/' . $article->slug)->assertOk()->getContent();
        $this->assertMatchesRegularExpression('#<meta property="og:image" content="https?://[^"]+/articles/og-cover-test\.png">#', $html);
        $this->assertStringContainsString('<meta property="og:image:type" content="image/png">', $html);
        $this->assertStringContainsString('<meta property="og:image:width" content="1">', $html);
        $this->assertMatchesRegularExpression('#<meta name="twitter:image" content="https?://[^"]+/articles/og-cover-test\.png">#', $html);
        $this->assertStringContainsString('<meta property="og:title" content="' . e($article->title . ' - Artikel SIP-Kes') . '">', $html);
        $this->assertStringContainsString('<meta property="og:url" content="' . route('articles.show', $article) . '">', $html);
    }

    public function test_bare_file_name_in_database_is_resolved_to_its_folder(): void
    {
        $this->storeImage('articles/hanya-nama-file.png');
        $article = Article::published()->firstOrFail();
        $article->update(['cover_image' => 'hanya-nama-file.png']);

        $this->get('/artikel/' . $article->slug)->assertOk()
            ->assertSee('/articles/hanya-nama-file.png">', false);
    }

    public function test_missing_cover_falls_back_to_default_share_image(): void
    {
        $article = Article::published()->firstOrFail();
        $article->update(['cover_image' => 'articles/tidak-ada.jpg', 'content' => '<p>Tanpa gambar.</p>']);

        $html = $this->get('/artikel/' . $article->slug)->assertOk()->getContent();
        $this->assertStringContainsString('<meta property="og:image" content="' . asset(Seo::DEFAULT_IMAGE) . '">', $html);
        $this->assertStringContainsString('<meta property="og:image:width" content="1200">', $html);
        $this->assertStringContainsString('<meta property="og:image:height" content="630">', $html);
    }

    public function test_og_image_is_never_a_data_uri(): void
    {
        // site_logo dari LogoSeeder berupa data:image/png;base64 — tidak bisa dibaca WhatsApp/Facebook.
        SiteSetting::set('site_logo', 'data:image/png;base64,' . self::PNG);

        foreach (['/', '/kontak', '/artikel'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            preg_match('#<meta property="og:image" content="([^"]+)">#', $html, $m);
            $this->assertNotEmpty($m, $url);
            $this->assertMatchesRegularExpression('#^https?://#', $m[1], $url);
            $this->assertStringNotContainsString('data:', $m[1], $url);
        }
    }

    public function test_news_uses_content_for_description_and_image_from_database(): void
    {
        $this->storeImage('gallery/og-news-test.png');
        $news = Gallery::firstOrFail();
        $news->update([
            'description' => 'Ringkasan berita untuk kartu.',
            'content' => '<p>Isi berita lengkap kegiatan TeFa.</p>',
            'image' => 'gallery/og-news-test.png',
        ]);

        $html = $this->get('/berita/' . $news->slug)->assertOk()->getContent();
        $this->assertStringContainsString('<meta name="description" content="Isi berita lengkap kegiatan TeFa.">', $html);
        $this->assertMatchesRegularExpression('#<meta property="og:image" content="https?://[^"]+/gallery/og-news-test\.png">#', $html);
    }

    public function test_home_page_has_complete_share_preview(): void
    {
        $html = $this->get('/')->assertOk()->getContent();
        foreach (['og:title', 'og:description', 'og:image', 'og:url', 'og:type', 'og:site_name'] as $prop) {
            $this->onlyOnce($html, '<meta property="' . $prop . '"');
        }
        $this->onlyOnce($html, '<meta name="description"');
        $this->onlyOnce($html, '<title>');
    }
}
