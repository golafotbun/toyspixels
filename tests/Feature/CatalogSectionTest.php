<?php

namespace Tests\Feature;

use Tests\TestCase;

class CatalogSectionTest extends TestCase
{
    /**
     * Test the homepage contains the Tahap 5 All Products catalog section with 12 items.
     */
    public function test_homepage_all_products_catalog_section(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('id="all-products"', escape: false);
        $response->assertSee('KATALOG LENGKAP');
        $response->assertSee('ALL PRODUCTS —');
        $response->assertSee('Rekomendasi Terpilih');
        $response->assertSee('Koleksi mainan dan gadget terbaik siap beli melalui link afiliasi resmi.');

        // Verify the 3 filter windows (Semua, Mainan, Technology)
        $response->assertSee('data-filter="semua"', escape: false);
        $response->assertSee('data-filter="mainan"', escape: false);
        $response->assertSee('data-filter="technology"', escape: false);

        // Verify the 2 action buttons per card
        $response->assertSee('Cek Detail');
        $response->assertSee('Beli Langsung');

        // Verify key products from the 12 items
        $response->assertSee('Gundam PG Unleashed RX-78-2');
        $response->assertSee('Tamiya Avante Black Special 4WD');
        $response->assertSee('LEGO Star Wars Millennium Falcon');
        $response->assertSee('Pop Mart Labubu Monster Art Toy');
        $response->assertSee('Beyblade X Dran Sword Starter Set');
        $response->assertSee('Rubik GAN 12 MagLev 3x3 Speedcube');
        $response->assertSee('Sony PlayStation 5 Slim Digital');
        $response->assertSee('Apple AirPods Max Wireless ANC');
        $response->assertSee('Logitech MX Master 3S Ergonomic Mouse');
        $response->assertSee('Keychron Q1 Pro Mechanical Keyboard');
        $response->assertSee('Nintendo Switch OLED Mario Red');
        $response->assertSee('Samsung Galaxy Tab S9 Ultra 5G');

        // Verify category text on cards uses 8 official categories
        $response->assertSee('Collectibles & Hobbies');
        $response->assertSee('Kids & Educational Toys');
        $response->assertSee('Games & Puzzles');
        $response->assertSee('Gaming & Entertainment');
        $response->assertSee('Gadgets & Wearables');
        $response->assertSee('Computers & Accessories');
        $response->assertSee('Mobile & Tablets');

        // Verify bottom button to custom category page
        $response->assertSee('LIHAT SELURUH KATALOG PRODUK');
        $response->assertSee('https://toyspixels.com/semuaproduk');

        // Verify Tahap 5 revision: No discount badge (% OFF) and no strikethrough price (line-through) in all-products section
        $content = $response->getContent();
        $allProductsSection = substr($content, strpos($content, 'id="all-products"'));
        $allProductsSection = substr($allProductsSection, 0, strpos($allProductsSection, 'id="artikel"'));

        $this->assertStringNotContainsString('% OFF', $allProductsSection, 'Katalog Tahap 5 tidak boleh memiliki badge diskon % OFF');
        $this->assertStringNotContainsString('line-through', $allProductsSection, 'Katalog Tahap 5 tidak boleh memiliki harga coret line-through');
        $this->assertStringContainsString('rounded-2xl', $allProductsSection, 'Bingkai foto produk harus menggunakan rounded rectangle');
        $this->assertStringContainsString('border-2', $allProductsSection, 'Bingkai foto produk harus memiliki border yang rapi');
        $this->assertStringContainsString('Rp 3.250.000', $allProductsSection);
        $this->assertStringContainsString('Rp 289.000', $allProductsSection);
    }

    /**
     * Test Tahap 5 revision: In all categories, underneath it contains links to each respective category page.
     */
    public function test_homepage_tahap5_has_links_to_specific_category_pages(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $content = $response->getContent();
        $allProductsSection = substr($content, strpos($content, 'id="all-products"'));
        $allProductsSection = substr($allProductsSection, 0, strpos($allProductsSection, 'id="artikel"'));

        // Verify 3 distinct CTA sections for each category
        $this->assertStringContainsString('id="catalogCtaAll"', $allProductsSection);
        $this->assertStringContainsString('id="catalogCtaMainan"', $allProductsSection);
        $this->assertStringContainsString('id="catalogCtaTechnology"', $allProductsSection);

        // Verify specific category links
        $this->assertStringContainsString('LIHAT SELURUH KATALOG MAINAN', $allProductsSection);
        $this->assertStringContainsString('LIHAT SELURUH KATALOG TEKNOLOGI', $allProductsSection);
        $this->assertStringContainsString('https://toyspixels.com/semuaproduk', $allProductsSection);
        $this->assertStringContainsString('https://toyspixels.com/katalogmainan', $allProductsSection);
        $this->assertStringContainsString('https://toyspixels.com/katalogteknologi', $allProductsSection);

        // Verify product cards have clickable category labels linking to their respective category pages
        $this->assertStringContainsString('https://toyspixels.com/collectibles', $allProductsSection);
        $this->assertStringContainsString('https://toyspixels.com/kidstoys', $allProductsSection);
        $this->assertStringContainsString('https://toyspixels.com/gamingentertainment', $allProductsSection);

        // Verify Cek Detail links to post article
        $this->assertStringContainsString('/post/gundam-pg-unleashed-rx-78-2', $allProductsSection);

        // Verify Beli Langsung links to affiliate URL
        $this->assertStringContainsString('https://shopee.co.id/gundam-pg-unleashed-rx78-2', $allProductsSection);
    }

    /**
     * Test post detail article page loads with required specifications format in top banner.
     */
    public function test_post_detail_page_has_required_spec_format(): void
    {
        $response = $this->get('/post/gundam-pg-unleashed-rx-78-2');

        $response->assertStatus(200);
        $response->assertSee('Gundam PG Unleashed RX-78-2');
        $response->assertSee('Collectibles & Hobbies');
        $response->assertSee('Kategori:');
        $response->assertSee('Judul:');
        $response->assertSee('Keterangan Judul:');
        $response->assertSee('Harga:');
        $response->assertSee('3.250.000');
        $response->assertSee('Beli Langsung:');
        $response->assertSee('https://shopee.co.id/gundam-pg-unleashed-rx78-2');
        $response->assertSee('Tags:');
        $response->assertSee('Beli Langsung di Shopee');
    }

    /**
     * Test products have proper tags for dynamic filtering (semua, mainan, technology).
     */
    public function test_homepage_tahap5_items_have_correct_tag_filtering_attributes(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $content = $response->getContent();
        $allProductsSection = substr($content, strpos($content, 'id="all-products"'));
        $allProductsSection = substr($allProductsSection, 0, strpos($allProductsSection, 'id="artikel"'));

        // Check that all 12 items have tag 'semua'
        $this->assertGreaterThanOrEqual(12, substr_count($allProductsSection, 'semua'));

        // Check that items have tag 'mainan'
        $this->assertGreaterThanOrEqual(6, substr_count($allProductsSection, 'mainan'));

        // Check that items have tag 'technology'
        $this->assertGreaterThanOrEqual(6, substr_count($allProductsSection, 'technology'));
    }

    /**
     * Test dedicated /semuaproduk, /katalogmainan, and /katalogteknologi pages load successfully.
     */
    public function test_tahap5_custom_routes_load_successfully(): void
    {
        $this->get('/semuaproduk')->assertStatus(200);
        $this->get('/katalogmainan')->assertStatus(200);
        $this->get('/katalogteknologi')->assertStatus(200);
        $this->get('/mainan')->assertRedirect('/katalogmainan');
        $this->get('/teknologi')->assertRedirect('/katalogteknologi');
    }

    /**
     * Test catalog products contain specific Shopee affiliate links matching their articles.
     */
    public function test_catalog_pages_contain_specific_shopee_links_from_articles(): void
    {
        $response = $this->get('/katalog');
        $response->assertStatus(200);

        // Verify specific Shopee links match the article affiliate_url
        $response->assertSee('https://shopee.co.id/gundam-pg-unleashed-rx78-2');
        $response->assertSee('https://shopee.co.id/tamiya-avante-black-special');
        $response->assertSee('https://shopee.co.id/lego-star-wars-millennium-falcon');
        $response->assertSee('https://shopee.co.id/pop-mart-labubu-monster');
        $response->assertSee('https://shopee.co.id/sony-playstation-5-slim-digital');
        $response->assertSee('https://shopee.co.id/samsung-galaxy-tab-s9-ultra');

        // Verify article links exist on the card
        $response->assertSee('/post/gundam-pg-unleashed-rx-78-2');
        $response->assertSee('/post/tamiya-avante-black-special-4wd');
        $response->assertSee('Cek Detail');
    }

    /**
     * Test pages semuaproduk strictly renders 12 products tagged with semuaproduk.
     */
    public function test_pages_semuaproduk_has_tag_semuaproduk_and_twelve_items(): void
    {
        $response = $this->get('/semuaproduk');
        $response->assertStatus(200);
        $response->assertSee('PAGES SEMUAPRODUK', escape: false);
        $response->assertSee('data-tag="semuaproduk"', escape: false);
        $response->assertSee('#semuaproduk');

        // Check both toy and tech products exist in all products
        $response->assertSee('Gundam PG Unleashed RX-78-2');
        $response->assertSee('Sony PlayStation 5 Slim Digital');
        $response->assertSee('Tamiya Avante Black Special 4WD');
        $response->assertSee('Nintendo Switch OLED Mario Red');

        // Assert items returned by KatalogService filter
        $items = \App\Services\KatalogService::filterByTag('semuaproduk');
        $this->assertGreaterThanOrEqual(12, count($items));
    }

    /**
     * Test pages produkmainan strictly renders 6 products tagged with produkmainan.
     */
    public function test_pages_produkmainan_has_tag_produkmainan_and_six_items(): void
    {
        $response = $this->get('/katalogmainan');
        $response->assertStatus(200);
        $response->assertSee('PAGES PRODUKMAINAN', escape: false);
        $response->assertSee('data-tag="produkmainan"', escape: false);
        $response->assertSee('#produkmainan');

        // Check toy products exist
        $response->assertSee('Gundam PG Unleashed RX-78-2');
        $response->assertSee('Tamiya Avante Black Special 4WD');
        $response->assertSee('LEGO Star Wars Millennium Falcon');
        $response->assertSee('Pop Mart Labubu Monster Art Toy');
        $response->assertSee('Beyblade X Dran Sword Starter Set');
        $response->assertSee('Rubik GAN 12 MagLev 3x3 Speedcube');

        // Check tech products do NOT exist in mainan grid
        $response->assertDontSee('data-tag="produkteknologi"', escape: false);

        // Assert items returned by KatalogService filter
        $items = \App\Services\KatalogService::filterByTag('produkmainan');
        $this->assertGreaterThanOrEqual(6, count($items));
    }

    /**
     * Test pages produkteknologi strictly renders 6 products tagged with produkteknologi.
     */
    public function test_pages_produkteknologi_has_tag_produkteknologi_and_six_items(): void
    {
        $response = $this->get('/katalogteknologi');
        $response->assertStatus(200);
        $response->assertSee('PAGES PRODUKTEKNOLOGI', escape: false);
        $response->assertSee('data-tag="produkteknologi"', escape: false);
        $response->assertSee('#produkteknologi');

        // Check tech products exist
        $response->assertSee('Sony PlayStation 5 Slim Digital');
        $response->assertSee('Apple AirPods Max Wireless ANC');
        $response->assertSee('Logitech MX Master 3S Ergonomic Mouse');
        $response->assertSee('Keychron Q1 Pro Mechanical Keyboard');
        $response->assertSee('Nintendo Switch OLED Mario Red');
        $response->assertSee('Samsung Galaxy Tab S9 Ultra 5G');

        // Check toy products do NOT exist in technology grid
        $response->assertDontSee('data-tag="produkmainan"', escape: false);

        // Assert items returned by KatalogService filter
        $items = \App\Services\KatalogService::filterByTag('produkteknologi');
        $this->assertGreaterThanOrEqual(6, count($items));
    }

    /**
     * Test that Tahap 4 and Tahap 5 showcases order the most recently updated products first.
     */
    public function test_tahap_4_and_tahap_5_order_latest_updated_products_first(): void
    {
        // 1. Verify KatalogService::all() puts Post 12 at index 0, followed by Post 11..1
        $all = \App\Services\KatalogService::all();
        $this->assertEquals('post-12', $all->first()['slug']);
        $this->assertEquals('post-11', $all->get(1)['slug']);
        $this->assertEquals('post-10', $all->get(2)['slug']);
        $this->assertEquals('post-9', $all->get(3)['slug']);
        $this->assertEquals('post-8', $all->get(4)['slug']);
        $this->assertEquals('post-7', $all->get(5)['slug']);
        $this->assertEquals('post-6', $all->get(6)['slug']);
        $this->assertEquals('post-5', $all->get(7)['slug']);
        $this->assertEquals('post-4', $all->get(8)['slug']);
        $this->assertEquals('post-3', $all->get(9)['slug']);
        $this->assertEquals('post-2', $all->get(10)['slug']);
        $this->assertEquals('post-1', $all->get(11)['slug']);

        // 2. Verify /katalog and /semuaproduk display post-12 before older posts
        $response = $this->get('/katalog');
        $response->assertStatus(200);
        $content = $response->getContent();
        $pos12 = strpos($content, '/post/post-12"');
        $pos11 = strpos($content, '/post/post-11"');
        $pos10 = strpos($content, '/post/post-10"');
        $pos9 = strpos($content, '/post/post-9"');
        $pos8 = strpos($content, '/post/post-8"');
        $pos7 = strpos($content, '/post/post-7"');
        $pos6 = strpos($content, '/post/post-6"');
        $pos1 = strpos($content, '/post/post-1"');
        $this->assertNotFalse($pos12);
        $this->assertNotFalse($pos11);
        $this->assertNotFalse($pos10);
        $this->assertNotFalse($pos9);
        $this->assertNotFalse($pos8);
        $this->assertNotFalse($pos7);
        $this->assertNotFalse($pos6);
        $this->assertNotFalse($pos1);
        $this->assertLessThan($pos11, $pos12, 'post-12 should appear before post-11 in /katalog');
        $this->assertLessThan($pos10, $pos11, 'post-11 should appear before post-10 in /katalog');
        $this->assertLessThan($pos9, $pos10, 'post-10 should appear before post-9 in /katalog');
        $this->assertLessThan($pos8, $pos9, 'post-9 should appear before post-8 in /katalog');
        $this->assertLessThan($pos7, $pos8, 'post-8 should appear before post-7 in /katalog');
        $this->assertLessThan($pos6, $pos7, 'post-7 should appear before post-6 in /katalog');
        $this->assertLessThan($pos1, $pos6, 'post-6 should appear before post-1 in /katalog');

        // 2b. Verify /katalogteknologi displays post-12 before post-11..post-5
        $techResponse = $this->get('/katalogteknologi');
        $techResponse->assertStatus(200);
        $techContent = $techResponse->getContent();
        $techPos12 = strpos($techContent, '/post/post-12"');
        $techPos11 = strpos($techContent, '/post/post-11"');
        $techPos10 = strpos($techContent, '/post/post-10"');
        $techPos9 = strpos($techContent, '/post/post-9"');
        $techPos8 = strpos($techContent, '/post/post-8"');
        $techPos5 = strpos($techContent, '/post/post-5"');
        $this->assertNotFalse($techPos12);
        $this->assertNotFalse($techPos11);
        $this->assertNotFalse($techPos10);
        $this->assertNotFalse($techPos9);
        $this->assertNotFalse($techPos8);
        $this->assertNotFalse($techPos5);
        $this->assertLessThan($techPos11, $techPos12, 'post-12 should appear before post-11 in /katalogteknologi');
        $this->assertLessThan($techPos10, $techPos11, 'post-11 should appear before post-10 in /katalogteknologi');
        $this->assertLessThan($techPos9, $techPos10, 'post-10 should appear before post-9 in /katalogteknologi');
        $this->assertLessThan($techPos8, $techPos9, 'post-9 should appear before post-8 in /katalogteknologi');
        $this->assertLessThan($techPos5, $techPos8, 'post-8 should appear before post-5 in /katalogteknologi');

        // 3. Verify Tahap 4 Category pages order newest first
        $mobiletablets = \App\Services\CategoryService::findBySlug('mobiletablets');
        $this->assertEquals('post-11', $mobiletablets['products'][0]['slug']);

        $gadgets = \App\Services\CategoryService::findBySlug('gadgetswearables');
        $this->assertEquals('post-12', $gadgets['products'][0]['slug']);
        $this->assertEquals('post-11', $gadgets['products'][1]['slug']);
        $this->assertEquals('post-10', $gadgets['products'][2]['slug']);
        $this->assertEquals('post-9', $gadgets['products'][3]['slug']);
        $this->assertEquals('post-8', $gadgets['products'][4]['slug']);
        $this->assertEquals('post-5', $gadgets['products'][5]['slug']);

        $collectibles = \App\Services\CategoryService::findBySlug('collectibles');
        $this->assertEquals('post-7', $collectibles['products'][0]['slug']);
        $this->assertEquals('post-6', $collectibles['products'][1]['slug']);

        $gamespuzzles = \App\Services\CategoryService::findBySlug('gamespuzzles');
        $this->assertEquals('post-7', $gamespuzzles['products'][0]['slug']);
        $this->assertEquals('post-6', $gamespuzzles['products'][1]['slug']);

        $kidstoys = \App\Services\CategoryService::findBySlug('kidstoys');
        $this->assertEquals('post-7', $kidstoys['products'][0]['slug']);
        $this->assertEquals('post-6', $kidstoys['products'][1]['slug']);
    }
}
