<?php

namespace Tests\Feature;

use App\Services\PostService;
use Tests\TestCase;

class PostDetailTest extends TestCase
{
    /**
     * Test Post 1 is accessible via /post/1 and /post/post-1.
     */
    public function test_post_1_is_accessible_via_slug_and_id(): void
    {
        $response1 = $this->get('/post/post-1');
        $response1->assertStatus(200);

        $response2 = $this->get('/post/1');
        $response2->assertStatus(200);

        $responseRedirect = $this->get('/post');
        $responseRedirect->assertRedirect('/post/post-1');
    }

    /**
     * Test Post 1 purchase header contains gallery photos (PS5), price, affiliate link, and detail specs.
     */
    public function test_post_1_has_top_banner_spot_with_specs_photo_price_and_affiliate_link(): void
    {
        $response = $this->get('/post/post-1');

        $response->assertStatus(200);

        // Verify gallery images and Shopee official badge
        $response->assertSee('images/toys/ps5/1.webp');
        $response->assertSee('images/toys/playstation.jpg');
        $response->assertSee('Shopee Official');

        // Verify Price in header
        $response->assertSee('14.630.000');

        // Verify Affiliate link
        $response->assertSee('https://s.shopee.co.id/Lp4WI31xi');
        $response->assertSee('Beli Langsung di Shopee');

        // Verify all 7 requested tags are present in post
        $tags = [
            'topproduk',
            'collectibles',
            'gamespuzzles',
            'gaming',
            'semuaproduk',
            'katalogmainan',
            'katalogteknologi',
        ];

        foreach ($tags as $tag) {
            $response->assertSee('#' . $tag);
            $response->assertSee($tag);
        }

        // Verify redundant specification block has been removed from Post 1 as requested
        $response->assertDontSee('Keterangan Judul:');
        $response->assertDontSee('Buy Now');
        $response->assertSee('Tags:');

        // Verify duplicate bottom specifications block has been removed so it is not written twice
        $response->assertDontSee('KETERANGAN & SPESIFIKASI ARTIKEL');

        // Verify Shopee specifications & bonus bundles are displayed cleanly in the post
        $response->assertSee('GARANSI RESMI SONY INDONESIA');
        $response->assertSee('EA FC 26');
        $response->assertSee('Kota Surabaya');

        // Verify for Post 1, the bottom action buttons are omitted so it stays completely clean
        $response->assertDontSee('Beli Langsung di Shopee Official');
    }

    /**
     * Test PostService methods.
     */
    public function test_post_service_methods(): void
    {
        $postBySlug = PostService::findBySlug('post-1');
        $this->assertNotNull($postBySlug);
        $this->assertEquals(1, $postBySlug['id']);
        $this->assertEquals('https://s.shopee.co.id/Lp4WI31xi', $postBySlug['affiliate_url']);

        $postById = PostService::findBySlug('1');
        $this->assertNotNull($postById);
        $this->assertEquals(1, $postById['id']);

        $post2BySlug = PostService::findBySlug('post-2');
        $this->assertNotNull($post2BySlug);
        $this->assertEquals(2, $post2BySlug['id']);
        $this->assertEquals('https://s.shopee.co.id/9zzc37VEVr', $post2BySlug['affiliate_url']);

        $post3BySlug = PostService::findBySlug('post-3');
        $this->assertNotNull($post3BySlug);
        $this->assertEquals(3, $post3BySlug['id']);
        $this->assertEquals('https://s.shopee.co.id/4B1p83lRaY', $post3BySlug['affiliate_url']);

        $post4BySlug = PostService::findBySlug('post-4');
        $this->assertNotNull($post4BySlug);
        $this->assertEquals(4, $post4BySlug['id']);
        $this->assertEquals('https://s.shopee.co.id/7AfX0Dko0S', $post4BySlug['affiliate_url']);

        $post5BySlug = PostService::findBySlug('post-5');
        $this->assertNotNull($post5BySlug);
        $this->assertEquals(5, $post5BySlug['id']);
        $this->assertEquals('https://s.shopee.co.id/6fjGPnW3uz', $post5BySlug['affiliate_url']);

        $post6BySlug = PostService::findBySlug('post-6');
        $this->assertNotNull($post6BySlug);
        $this->assertEquals(6, $post6BySlug['id']);
        $this->assertEquals('https://s.shopee.co.id/6q2gdnN6ym', $post6BySlug['affiliate_url']);

        $post7BySlug = PostService::findBySlug('post-7');
        $this->assertNotNull($post7BySlug);
        $this->assertEquals(7, $post7BySlug['id']);
        $this->assertEquals('https://s.shopee.co.id/7fbnfEhQMU', $post7BySlug['affiliate_url']);

        $post8BySlug = PostService::findBySlug('post-8');
        $this->assertNotNull($post8BySlug);
        $this->assertEquals(8, $post8BySlug['id']);
        $this->assertEquals('https://s.shopee.co.id/1W1BiPuKeM', $post8BySlug['affiliate_url']);

        $post9BySlug = PostService::findBySlug('post-9');
        $this->assertNotNull($post9BySlug);
        $this->assertEquals(9, $post9BySlug['id']);
        $this->assertEquals('https://s.shopee.co.id/AKcf9qYRYS', $post9BySlug['affiliate_url']);

        $post10BySlug = PostService::findBySlug('post-10');
        $this->assertNotNull($post10BySlug);
        $this->assertEquals(10, $post10BySlug['id']);
        $this->assertEquals('https://s.shopee.co.id/8fURC6FqTD', $post10BySlug['affiliate_url']);

        $post11BySlug = PostService::findBySlug('post-11');
        $this->assertNotNull($post11BySlug);
        $this->assertEquals(11, $post11BySlug['id']);
        $this->assertEquals('https://s.shopee.co.id/8KranvwnYP', $post11BySlug['affiliate_url']);

        $post12BySlug = PostService::findBySlug('post-12');
        $this->assertNotNull($post12BySlug);
        $this->assertEquals(12, $post12BySlug['id']);
        $this->assertEquals('https://s.shopee.co.id/2gDE4oLBTR', $post12BySlug['affiliate_url']);

        $this->assertCount(7, PostService::filterByTag('topproduk'));
        $this->assertCount(1, PostService::filterByTag('gaming'));
        $this->assertCount(6, PostService::filterByTag('collectibles'));
        $this->assertCount(3, PostService::filterByTag('gamespuzzles'));
        $this->assertCount(12, PostService::filterByTag('semuaproduk'));
        $this->assertCount(6, PostService::filterByTag('katalogmainan'));
        $this->assertCount(8, PostService::filterByTag('katalogteknologi'));
        $this->assertCount(5, PostService::filterByTag('kidstoys'));
        $this->assertCount(1, PostService::filterByTag('outdoorrc'));
        $this->assertCount(6, PostService::filterByTag('gadgets'));
        $this->assertCount(6, PostService::filterByTag('gadgetswearables'));
        $this->assertCount(1, PostService::filterByTag('mobiletablets'));
    }

    /**
     * Test /topproduk/post-1..post-7 redirects to /post/{slug}.
     */
    public function test_topproduk_links_directly_to_post_detail(): void
    {
        $response = $this->get('/topproduk/post-1');
        $response->assertRedirect('/post/post-1');

        $response2 = $this->get('/topproduk/post-2');
        $response2->assertRedirect('/post/post-2');

        $response3 = $this->get('/topproduk/post-3');
        $response3->assertRedirect('/post/post-3');

        $response4 = $this->get('/topproduk/post-4');
        $response4->assertRedirect('/post/post-4');

        $response5 = $this->get('/topproduk/post-5');
        $response5->assertRedirect('/post/post-5');

        $response6 = $this->get('/topproduk/post-6');
        $response6->assertRedirect('/post/post-6');

        $response7 = $this->get('/topproduk/post-7');
        $response7->assertRedirect('/post/post-7');

        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeContent = $homeResponse->getContent();
        $this->assertStringContainsString('href="http://localhost:8000/post/post-1"', $homeContent);
        $this->assertStringContainsString('href="http://localhost:8000/post/post-2"', $homeContent);
        $this->assertStringContainsString('href="http://localhost:8000/post/post-3"', $homeContent);
        $this->assertStringContainsString('href="http://localhost:8000/post/post-4"', $homeContent);
        $this->assertStringContainsString('href="http://localhost:8000/post/post-5"', $homeContent);
        $this->assertStringContainsString('href="http://localhost:8000/post/post-6"', $homeContent);
        $this->assertStringContainsString('href="http://localhost:8000/post/post-7"', $homeContent);

        $topResponse = $this->get('/topproduk');
        $topResponse->assertStatus(200);
        $topContent = $topResponse->getContent();
        $this->assertStringContainsString('href="http://localhost:8000/post/post-1"', $topContent);
        $this->assertStringContainsString('href="http://localhost:8000/post/post-2"', $topContent);
        $this->assertStringContainsString('href="http://localhost:8000/post/post-3"', $topContent);
        $this->assertStringContainsString('href="http://localhost:8000/post/post-4"', $topContent);
        $this->assertStringContainsString('href="http://localhost:8000/post/post-5"', $topContent);
        $this->assertStringContainsString('href="http://localhost:8000/post/post-6"', $topContent);
        $this->assertStringContainsString('href="http://localhost:8000/post/post-7"', $topContent);
    }

    /**
     * Test Post 2 detail page loads correctly with all required elements.
     */
    public function test_post_2_detail_page_loads_cleanly(): void
    {
        $response = $this->get('/post/post-2');
        $response->assertStatus(200);
        $response->assertSee('Snapzy Mobil RC Off Road 4WD');
        $response->assertSee('212.000');
        $response->assertSee('Rp 261.000');
        $response->assertSee('https://s.shopee.co.id/9zzc37VEVr');
        $response->assertSee('811 Penilaian');
        $response->assertSee('Garansi Produsen 1 Bulan');
        $response->assertSee('Fitur Semprotan Kabut');
        $response->assertSee('Sistem 4WD Panjat Segala Medan');
        $response->assertSee('images/toys/post-2/1.webp');
        $response->assertSee('images/toys/post-2/2.webp');
        $response->assertSee('images/toys/post-2/3.webp');
        $response->assertDontSee('Beli Langsung di Shopee Official');
    }

    /**
     * Test Post 3 detail page loads correctly with all required elements.
     */
    public function test_post_3_detail_page_loads_cleanly(): void
    {
        $response = $this->get('/post/post-3');
        $response->assertStatus(200);
        $response->assertSee('Bandai HGBF 1/144 Wing Zero Honoo');
        $response->assertSee('888.888');
        $response->assertSee('https://s.shopee.co.id/4B1p83lRaY');
        $response->assertSee('7 Penilaian');
        $response->assertSee('100% Original Bandai');
        $response->assertSee('Desain Sayap Api Honoo Custom');
        $response->assertSee('Twin Buster Rifle');
        $response->assertSee('images/toys/post-3/1.webp');
        $response->assertSee('images/toys/post-3/2.webp');
        $response->assertSee('images/toys/post-3/3.webp');
        $response->assertSee('images/toys/post-3/4.webp');
        $response->assertDontSee('Beli Langsung di Shopee Official');
    }

    /**
     * Test Post 4 detail page loads correctly with all required elements.
     */
    public function test_post_4_detail_page_loads_cleanly(): void
    {
        $response = $this->get('/post/post-4');
        $response->assertStatus(200);
        $response->assertSee('Hot Wheels Premium Formula 1 2025 Series');
        $response->assertSee('135.920');
        $response->assertSee('https://s.shopee.co.id/7AfX0Dko0S');
        $response->assertSee('273 Penilaian');
        $response->assertSee('100% Original Hot Wheels');
        $response->assertSee('Official F1 2025 Team Liveries');
        $response->assertSee('Real Riders Ban Karet');
        $response->assertSee('images/toys/post-4/1.webp');
        $response->assertSee('images/toys/post-4/2.webp');
        $response->assertSee('images/toys/post-4/3.webp');
        $response->assertDontSee('Beli Langsung di Shopee Official');
    }

    /**
     * Test Post 5 detail page loads correctly with all required elements.
     */
    public function test_post_5_detail_page_loads_cleanly(): void
    {
        $response = $this->get('/post/post-5');
        $response->assertStatus(200);
        $response->assertSee('HUAWEI FreeBuds SE 5 MAX');
        $response->assertSee('449.000');
        $response->assertSee('https://s.shopee.co.id/6fjGPnW3uz');
        $response->assertSee('1,2RB Penilaian');
        $response->assertSee('Garansi Resmi Huawei 12 Bulan');
        $response->assertSee('80 Jam Ultra-Long Battery Life');
        $response->assertSee('52dB Active Noise Cancellation');
        $response->assertSee('Hi-Res Wireless Audio');
        $response->assertSee('images/toys/post-5/1.webp');
        $response->assertSee('images/toys/post-5/8.webp');
        $response->assertDontSee('Beli Langsung di Shopee Official');
    }

    /**
     * Test Post 6 detail page loads correctly with all required elements.
     */
    public function test_post_6_detail_page_loads_cleanly(): void
    {
        $response = $this->get('/post/post-6');
        $response->assertStatus(200);
        $response->assertSee('Jurassic World Rebirth Distortus Rex');
        $response->assertSee('1.399.900');
        $response->assertSee('https://s.shopee.co.id/6q2gdnN6ym');
        $response->assertSee('94 Penilaian');
        $response->assertSee('100% Original Mattel');
        $response->assertSee('Movie Feature Villain Dino');
        $response->assertSee('Dynamic Roar & Rampage Sound Effects');
        $response->assertSee('Full Articulation & Battle Action');
        $response->assertSee('images/toys/post-6/1.webp');
        $response->assertSee('images/toys/post-6/5.webp');
        $response->assertDontSee('Beli Langsung di Shopee Official');
    }

    /**
     * Test Post 7 detail page loads correctly with all required elements.
     */
    public function test_post_7_detail_page_loads_cleanly(): void
    {
        $response = $this->get('/post/post-7');
        $response->assertStatus(200);
        $response->assertSee('360Pcs Kartu Pokemon TCG Booster Box');
        $response->assertSee('112.400');
        $response->assertSee('https://s.shopee.co.id/7fbnfEhQMU');
        $response->assertSee('385 Penilaian');
        $response->assertSee('100% Produk Baru & Segel Box');
        $response->assertSee('360 Pcs Kartu Jumbo Booster Box');
        $response->assertSee('Hologram Foil & Artwork Tajam');
        $response->assertSee('Siap Battle TCG & Koleksi Binder');
        $response->assertSee('images/toys/post-7/1.webp');
        $response->assertSee('images/toys/post-7/8.webp');
        $response->assertDontSee('Beli Langsung di Shopee Official');
    }

    /**
     * Test Post 8 detail page loads correctly with clean Post 1 layout and is excluded from Top Produk.
     */
    public function test_post_8_detail_page_loads_cleanly(): void
    {
        $response = $this->get('/post/post-8');
        $response->assertStatus(200);
        $response->assertSee('FREE 3 Roll Printer Thermal Bluetooth 58mm');
        $response->assertSee('84.000 - Rp 350.786');
        $response->assertSee('https://s.shopee.co.id/1W1BiPuKeM');
        $response->assertSee('29,9RB Penilaian');
        $response->assertSee('Garansi Supplier 12 Bulan');
        $response->assertSee('Koneksi Ganda Bluetooth');
        $response->assertSee('Cetak Cepat 90mm/s Tanpa Tinta');
        $response->assertSee('Port RJ11 Cash Drawer');
        $response->assertSee('images/toys/post-8/1.webp');
        $response->assertSee('images/toys/post-8/6.webp');
        $response->assertDontSee('Beli Langsung di Shopee Official');

        // Ensure Post 8 is NOT included in /topproduk (Tag 1 was intentionally left empty)
        $topResponse = $this->get('/topproduk');
        $topResponse->assertStatus(200);
        $topResponse->assertDontSee('/post/post-8');
    }

    /**
     * Test Post 9 detail page loads correctly with clean Post 1 layout and is excluded from Top Produk.
     */
    public function test_post_9_detail_page_loads_cleanly(): void
    {
        $response = $this->get('/post/post-9');
        $response->assertStatus(200);
        $response->assertSee('Osmo Pocket 3 DJ02 Pocket Gimbal Camera 4K HD');
        $response->assertSee('732.493');
        $response->assertSee('https://s.shopee.co.id/AKcf9qYRYS');
        $response->assertSee('9 Penilaian');
        $response->assertSee('15 Hari Pengembalian');
        $response->assertSee('Lensa Putar 360°');
        $response->assertSee('Layar Putar 2.0 Inci');
        $response->assertSee('Baterai Jumbo 2000 mAh LiPo');
        $response->assertSee('images/toys/post-9/1.webp');
        $response->assertSee('images/toys/post-9/9.webp');
        $response->assertDontSee('Beli Langsung di Shopee Official');

        // Ensure Post 9 is NOT included in /topproduk (Tag 1 was intentionally left empty)
        $topResponse = $this->get('/topproduk');
        $topResponse->assertStatus(200);
        $topResponse->assertDontSee('/post/post-9');
    }

    /**
     * Test Post 10 detail page loads correctly with clean Post 1 layout and is excluded from Top Produk.
     */
    public function test_post_10_detail_page_loads_cleanly(): void
    {
        $response = $this->get('/post/post-10');
        $response->assertStatus(200);
        $response->assertSee('Bantal Pijat Leher Elektrik Travel-O');
        $response->assertSee('450.200');
        $response->assertSee('https://s.shopee.co.id/8fURC6FqTD');
        $response->assertSee('13 Penilaian');
        $response->assertSee('Bebas Pengembalian');
        $response->assertSee('3 Mode Pijat Rotasi 360°');
        $response->assertSee('Memory Foam Tebal');
        $response->assertSee('Baterai Rechargeable hingga 2000 mAh');
        $response->assertSee('images/toys/post-10/1.webp');
        $response->assertSee('images/toys/post-10/9.webp');
        $response->assertDontSee('Beli Langsung di Shopee Official');

        // Ensure Post 10 is NOT included in /topproduk (Tag 1 was intentionally left empty)
        $topResponse = $this->get('/topproduk');
        $topResponse->assertStatus(200);
        $topResponse->assertDontSee('/post/post-10');
    }

    /**
     * Test Post 11 detail page loads correctly with clean Post 1 layout and is excluded from Top Produk.
     */
    public function test_post_11_detail_page_loads_cleanly(): void
    {
        $response = $this->get('/post/post-11');
        $response->assertStatus(200);
        $response->assertSee('GOOJODOQ 5000mAh Mini Powerbank');
        $response->assertSee('109.000 - Rp 129.000');
        $response->assertSee('https://s.shopee.co.id/8KranvwnYP');
        $response->assertSee('4,5RB Penilaian');
        $response->assertSee('15 Hari Pengembalian');
        $response->assertSee('Colokan Lipat Ganda Lightning');
        $response->assertSee('Hidden Stand');
        $response->assertSee('Layar LED Digital');
        $response->assertSee('images/toys/post-11/1.webp');
        $response->assertSee('images/toys/post-11/9.webp');
        $response->assertDontSee('Beli Langsung di Shopee Official');

        // Ensure Post 11 is NOT included in /topproduk (Tag 1 was intentionally left empty)
        $topResponse = $this->get('/topproduk');
        $topResponse->assertStatus(200);
        $topResponse->assertDontSee('/post/post-11');
    }

    /**
     * Test Post 12 detail page loads correctly with clean Post 1 layout and is excluded from Top Produk.
     */
    public function test_post_12_detail_page_loads_cleanly(): void
    {
        $response = $this->get('/post/post-12');
        $response->assertStatus(200);
        $response->assertSee('GOOJODOQ GFS007 Mini Turbo Kipas Angin');
        $response->assertSee('78.900 - Rp 259.000');
        $response->assertSee('https://s.shopee.co.id/2gDE4oLBTR');
        $response->assertSee('3,8RB Penilaian');
        $response->assertSee('15 Hari Pengembalian');
        $response->assertSee('Motor Brushless 20.000 RPM');
        $response->assertSee('100 Level Pengaturan Kecepatan Presisi');
        $response->assertSee('Baterai 4000mAh Tahan 2–12 Jam');
        $response->assertSee('images/toys/post-12/1.webp');
        $response->assertSee('images/toys/post-12/9.webp');
        $response->assertDontSee('Beli Langsung di Shopee Official');

        // Ensure Post 12 is NOT included in /topproduk (Tag 1 was intentionally left empty)
        $topResponse = $this->get('/topproduk');
        $topResponse->assertStatus(200);
        $topResponse->assertDontSee('/post/post-12');
    }
}
