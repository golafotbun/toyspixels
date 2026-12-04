<?php

namespace App\Services;

use Illuminate\Support\Collection;

class PostService
{
    /**
     * Data Koleksi Artikel Post Resmi toyspixels.com
     * Post 1: Produk resmi Shopee affiliate dengan banner spot spesifikasi atas
     */
    protected static array $posts = [
        [
            'id' => 1,
            'slug' => 'post-1',
            'aliases' => ['1', 'post-1', 'post1', 'produk-1'],
            'title' => 'SONY PS5 Playstation 5 Disc Digital GARANSI RESMI SONY INDONESIA Bonus Bundle Banyak Games',
            'display_title' => 'Sony PS5 Playstation 5 Disc',
            'subtitle' => 'Konsol PS5 Garansi Resmi Sony Indonesia dengan Garansi 1 Tahun Full Spare Part & Servis, Gratis Refill Seumur Hidup, serta Bonus Bundle 400+ Games termasuk EA FC 26 & Game Story Blockbuster',
            'category_name' => 'Collectibles & Hobbies',
            'category_slug' => 'collectibles',
            'category_url' => 'https://toyspixels.com/collectibles',
            'price' => '14.630.000',
            'raw_price' => 14630000,
            'original_price' => 'Rp 17.800.000',
            'discount_badge' => 'SAVE 18% | GARANSI RESMI',
            'rating' => '4.9',
            'sold' => '1.1rb+',
            'image' => 'images/toys/ps5/1.webp',
            'gallery' => [
                'images/toys/ps5/1.webp',
                'images/toys/ps5/2.webp',
                'images/toys/playstation.jpg',
            ],
            'affiliate_url' => 'https://s.shopee.co.id/Lp4WI31xi',
            'shopee_url' => 'https://s.shopee.co.id/Lp4WI31xi',
            'tokopedia_url' => 'https://tokopedia.com',
            'tag' => 'topproduk',
            'post_date' => '2026-11-25',
            'tags' => [
                'topproduk',
                'collectibles',
                'gamespuzzles',
                'gaming',
                'gamingentertainment',
                'gadget',
                'technology',
                'semuaproduk',
                'katalogmainan',
                'katalogteknologi',
            ],
            'summary' => 'Sony PlayStation 5 Console Gaming & Collectible Edition resmi dengan jaminan 100% Original, 100% Works, dan 100% On-Time Delivery. Dilengkapi garansi 1 tahun full spare part dan servis, gratis refill games seumur hidup, serta bundle ratusan game populer siap online maupun offline.',
            'content' => '<div class="space-y-6 text-slate-700 leading-relaxed">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 not-prose my-4">
        <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200">
            <h4 class="font-black text-[#1677d2] text-sm flex items-center gap-2 mb-1.5">
                <span>🛡️</span> Jaminan Garansi Resmi 1 Tahun
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Garansi 1 tahun FULL spare part + servis. Jika ada spare part yang rusak dalam 1 tahun, diganti <strong>GRATIS 100%</strong> (S&K berlaku).
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200">
            <h4 class="font-black text-amber-700 text-sm flex items-center gap-2 mb-1.5">
                <span>🔄</span> Gratis Refill Seumur Hidup
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Bebas ganti dan isi ulang games sepuasnya kapan saja tanpa biaya tambahan.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200">
            <h4 class="font-black text-emerald-700 text-sm flex items-center gap-2 mb-1.5">
                <span>🎮</span> Exclusive Free Bonus Game
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Langsung mendapatkan bonus gratis game sepak bola terbaru <strong>EA FC 26</strong> siap main!
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-purple-50/70 border border-purple-200">
            <h4 class="font-black text-purple-700 text-sm flex items-center gap-2 mb-1.5">
                <span>✅</span> Quality Verified (GBM)
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                100% Original, 100% Works, Bisa Online & Offline, Bisa Kaset / Digital, dan <strong>BUKAN HEN / Refurbished</strong>.
            </p>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-black text-[#0B1A30] mb-3 flex items-center gap-2">
            <span>📦</span> Kelengkapan Fullset Unit
        </h3>
        <ul class="list-disc list-inside space-y-1.5 text-sm text-slate-600 bg-slate-50 p-4 rounded-2xl border border-slate-200">
            <li><strong>1x</strong> Sony PlayStation 5 (Digital / Disc Edition)</li>
            <li><strong>1 - 2x</strong> DualSense Wireless Controller Original (Pilihan Varian)</li>
            <li><strong>1x</strong> Kabel Micro USB / Type-C Charging</li>
            <li><strong>1x</strong> Kabel Power Original</li>
            <li><strong>1x</strong> Kabel HDMI High-Speed 4K</li>
            <li><strong>1x</strong> Box Fullset Original & Buku Panduan</li>
        </ul>
    </div>

    <div>
        <h3 class="text-lg font-black text-[#0B1A30] mb-3 flex items-center gap-2">
            <span>🔥</span> Pilihan Bonus Paket Games Digital Siap Main
        </h3>
        <div class="space-y-3 text-sm">
            <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-sm">
                <div class="font-extrabold text-[#1677d2] text-sm mb-1">
                    1. Paket Games Campur (EA Play) — Total 80+ Games Populer
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Termasuk: <em>eFootball / PES Terbaru, PUBG, EA FC 26, Madden 23, UFC 4, Star Wars Jedi Fallen Order, NFS Heat, Plants vs Zombies Neighborville, Anthem, Battlefield 2042, Fortnite, The Sims 4, A Way Out, Titanfall 2, Battlefield 1, Battlefield Hardline, COD Warzone, Mass Effect, Battlefield 4, Apex Legends, Genshin Impact, NBA Live 19, It Takes Two, F1 22, Dirt 5, Dirt Rally 2.0</em>, dan puluhan game lainnya.
                </p>
            </div>

            <div class="p-4 rounded-2xl bg-white border border-slate-200 shadow-sm">
                <div class="font-extrabold text-[#1677d2] text-sm mb-1">
                    2. Paket Games Story (PS Plus Extra) — Total 100+ Blockbuster Games
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Termasuk: <em>God of War, Ghost of Tsushima, Spider-Man, Spider-Man Miles Morales, Horizon Forbidden West, Final Fantasy All Series, Assassin\'s Creed All Series, Uncharted 4, Uncharted Lost Legacy, Mortal Kombat 11, Yakuza Kiwami, Naruto, DMC V, Far Cry 5, Harvest Moon, Injustice 2, Guardians of the Galaxy, Tekken 7, Resident Evil 7, Watch Dogs Legion, Days Gone, Batman Arkham, Detroit Become Human, Riders Republic, The Crew</em>, dan game story blockbuster lainnya.
                </p>
            </div>

            <div class="p-4 rounded-2xl bg-blue-50/60 border border-blue-200 shadow-sm">
                <div class="font-extrabold text-[#1677d2] text-sm mb-1">
                    3. Paket Games Lengkap — Total 400++ Games
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Kombinasi lengkap <strong>[Games Campur] + [Games Story]</strong> dengan total lebih dari 400 game siap main, serta opsi Tanpa Games, Bola Terbaru, dan persiapan rilis GTA VI.
                </p>
            </div>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-black text-[#0B1A30] mb-3 flex items-center gap-2">
            <span>⚙️</span> Spesifikasi Produk
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs font-mono">
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Merek</span>
                <span class="font-black text-slate-800">Sony</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Kondisi</span>
                <span class="font-black text-slate-800">Baru (100% Original)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Tegangan</span>
                <span class="font-black text-slate-800">220V</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Built-in Battery</span>
                <span class="font-black text-slate-800">Ya (DualSense)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Dikirim Dari</span>
                <span class="font-black text-slate-800">Kota Surabaya</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Garansi Mesin</span>
                <span class="font-black text-emerald-600">1 Tahun Full</span>
            </div>
        </div>
    </div>
</div>',
            'specs' => [
                'Kategori' => 'Collectibles & Hobbies',
                'Judul' => 'SONY PS5 Playstation 5 Disc Digital GARANSI RESMI SONY INDONESIA Bonus Bundle Banyak Games',
                'Keterangan Judul' => 'Konsol PS5 Garansi Resmi Sony Indonesia dengan Garansi 1 Tahun Full Spare Part & Servis, Gratis Refill Seumur Hidup, serta Bonus Bundle 400+ Games termasuk EA FC 26 & Game Story Blockbuster',
                'harga' => '14.630.000',
                'beli langsung' => 'https://s.shopee.co.id/Lp4WI31xi',
                'tags' => 'topproduk, collectibles, gamespuzzles, gaming, semuaproduk, katalogmainan, katalogteknologi',
            ],
        ],
        [
            'id' => 2,
            'slug' => 'post-2',
            'aliases' => ['2', 'post-2', 'post2', 'produk-2', 'snapzy-rc-offroad', 'snapzy-mobil-rc-off-road-4wd'],
            'title' => 'Snapzy Mobil RC Off Road 4WD 2.4GHz Lampu LED Semprotan Kabut Rechargeable',
            'display_title' => 'Snapzy Mobil RC Off Road 4WD',
            'subtitle' => 'Mobil RC Off Road 4WD dari Snapzy dengan Desain Sporty, Ban Besar Bertekstur, Lampu LED Keren, Efek Semprotan Kabut Realistis, serta Baterai Isi Ulang USB Siap Panjat Segala Medan',
            'category_name' => 'Kids & Educational Toys',
            'category_slug' => 'kidstoys',
            'category_url' => 'https://toyspixels.com/kidstoys',
            'age' => '6 - 14 Tahun',
            'type' => 'Mobil RC 4WD',
            'age_type' => '6 - 14 Tahun/Mobil RC 4WD',
            'price' => '212.000',
            'raw_price' => 212000,
            'original_price' => 'Rp 261.000',
            'discount_badge' => 'POTONGAN Rp2RB | 19% OFF',
            'rating' => '4.8',
            'sold' => '1.0rb+',
            'reviews_count' => '811',
            'warranty' => 'Garansi Produsen 1 Bulan',
            'image' => 'images/toys/post-2/1.webp',
            'thumbnail' => 'images/toys/post-2/1.webp',
            'gallery' => [
                'images/toys/post-2/1.webp',
                'images/toys/post-2/2.webp',
                'images/toys/post-2/3.webp',
            ],
            'affiliate_url' => 'https://s.shopee.co.id/9zzc37VEVr',
            'shopee_url' => 'https://s.shopee.co.id/9zzc37VEVr',
            'tokopedia_url' => 'https://tokopedia.com',
            'tag' => 'topproduk',
            'tags' => [
                'topproduk',
                'kidstoys',
                'collectibles',
                'outdoorrc',
                'semuaproduk',
                'katalogmainan',
            ],
            'post_date' => '2026-11-26',
            'summary' => 'Mobil RC Off Road 4WD dari Snapzy hadir dengan desain sporty, ban besar bertekstur, lampu LED, dan efek semprotan kabut realistis yang membuat permainan semakin seru. Menggunakan remote control 2.4GHz responsif dan mudah dikendalikan hingga jarak 50 meter dengan baterai isi ulang USB praktis.',
            'content' => '<div class="space-y-6 text-slate-700 leading-relaxed">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 not-prose my-4">
        <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200">
            <h4 class="font-black text-[#1677d2] text-sm flex items-center gap-2 mb-1.5">
                <span>💨</span> Fitur Semprotan Kabut (Spray Effect)
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Tersedia efek semprotan kabut uap air realistis dari knalpot belakang. Cukup isi air bersih dengan botol pengisi kecil yang disediakan!
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200">
            <h4 class="font-black text-amber-700 text-sm flex items-center gap-2 mb-1.5">
                <span>⚡</span> Sistem 4WD Panjat Segala Medan
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Empat roda bergerak aktif membantu mobil lebih stabil, lincah, dan tangguh di aspal, rumput, tanah berpasir, hingga jalanan berbatu.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200">
            <h4 class="font-black text-emerald-700 text-sm flex items-center gap-2 mb-1.5">
                <span>💡</span> Lampu Headlight LED Keren
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Dilengkapi efek lampu LED depan yang terang dan atraktif untuk keseruan balapan siang maupun malam hari.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-purple-50/70 border border-purple-200">
            <h4 class="font-black text-purple-700 text-sm flex items-center gap-2 mb-1.5">
                <span>🔋</span> Baterai Rechargeable USB Praktis
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Menggunakan baterai 3.7V 800mAh isi ulang tahan hingga 40 menit bermain, mudah di-charge menggunakan kabel USB yang disertakan.
            </p>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-black text-[#0B1A30] mb-3 flex items-center gap-2">
            <span>📦</span> Kelengkapan Paket Produk
        </h3>
        <ul class="list-disc list-inside space-y-1.5 text-sm text-slate-600 bg-slate-50 p-4 rounded-2xl border border-slate-200">
            <li><strong>1x</strong> Mobil RC Off-Road 4WD Snapzy (Varian Warna Pilihan)</li>
            <li><strong>1x</strong> Remote Control 2.4GHz Responsif (Jangkauan hingga 50m)</li>
            <li><strong>1x</strong> Baterai Mobil 3.7V 800mAh Rechargeable</li>
            <li><strong>1x</strong> Kabel USB Charging Praktis</li>
            <li><strong>1x</strong> Botol Kecil Pengisi Air Spray Kabut</li>
            <li><strong>1x</strong> Buku Panduan &amp; Kotak Box Kemasan Original Snapzy</li>
        </ul>
    </div>

    <div>
        <h3 class="text-lg font-black text-[#0B1A30] mb-3 flex items-center gap-2">
            <span>⚙️</span> Spesifikasi Teknis Produk
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs font-mono">
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Merek</span>
                <span class="font-black text-slate-800">Snapzy Official</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Sistem Gerak</span>
                <span class="font-black text-slate-800">4WD Off-Road</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Frekuensi</span>
                <span class="font-black text-slate-800">2.4GHz Wireless</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Kecepatan</span>
                <span class="font-black text-emerald-600">Hingga 25 km/jam</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Jarak Kendali</span>
                <span class="font-black text-slate-800">Hingga 50 Meter</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Waktu Main</span>
                <span class="font-black text-slate-800">Hingga 40 Menit</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Dimensi Mobil</span>
                <span class="font-black text-slate-800">22 x 16.5 x 10 cm</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Rekomendasi Usia</span>
                <span class="font-black text-slate-800">6 - 14 Tahun</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Dikirim Dari</span>
                <span class="font-black text-slate-800">Kab. Tangerang</span>
            </div>
        </div>
    </div>
</div>',
            'specs' => [
                'Kategori' => 'Kids & Educational Toys / Mobil Remote Control',
                'Judul' => 'Snapzy Mobil RC Off Road 4WD 2.4GHz Lampu LED Semprotan Kabut Rechargeable',
                'Keterangan Judul' => 'Mobil RC Off Road 4WD dari Snapzy dengan Desain Sporty, Ban Besar Bertekstur, Lampu LED Keren, Efek Semprotan Kabut Realistis, serta Baterai Isi Ulang USB Siap Panjat Segala Medan',
                'Harga' => 'Rp 212.000',
                'harga' => '212.000',
                'Beli Langsung' => 'https://s.shopee.co.id/9zzc37VEVr',
                'beli langsung' => 'https://s.shopee.co.id/9zzc37VEVr',
                'tags' => 'topproduk, kidstoys, collectibles, outdoorrc, semuaproduk, katalogmainan',
            ],
        ],
        [
            'id' => 3,
            'slug' => 'post-3',
            'aliases' => ['3', 'post-3', 'post3', 'produk-3', 'wing-zero-honoo', 'bandai-hgbf-wing-zero-honoo'],
            'title' => 'Bandai HGBF 1/144 Wing Zero Honoo ORI BANDAI Gundam New Ori Mainan Robot Mainan Gundam Hadiah Ulang Tahun Birthday Gift',
            'display_title' => 'Bandai HGBF Wing Zero Honoo',
            'subtitle' => 'Model Kit Gunpla HGBF 1/144 Wing Zero Honoo Original Bandai Spirits Jepang dengan Desain Sayap Api Oranye Transparan Ikonik, Persenjataan Twin Buster Rifle, dan Box Kemasan Mulus Terawat',
            'category_name' => 'Collectibles & Hobbies',
            'category_slug' => 'collectibles',
            'category_url' => 'https://toyspixels.com/collectibles',
            'age' => '15+ / Semua Usia',
            'type' => 'Gunpla HGBF 1/144',
            'age_type' => '15+/Gunpla HGBF',
            'price' => '888.888',
            'raw_price' => 888888,
            'original_price' => 'Rp 999.000',
            'discount_badge' => 'CICILAN 0% | 100% ORI BANDAI',
            'rating' => '5.0',
            'sold' => '407 Terjual',
            'reviews_count' => '7',
            'warranty' => '100% Original Bandai',
            'image' => 'images/toys/post-3/1.webp',
            'thumbnail' => 'images/toys/post-3/1.webp',
            'gallery' => [
                'images/toys/post-3/1.webp',
                'images/toys/post-3/2.webp',
                'images/toys/post-3/3.webp',
                'images/toys/post-3/4.webp',
            ],
            'affiliate_url' => 'https://s.shopee.co.id/4B1p83lRaY',
            'shopee_url' => 'https://s.shopee.co.id/4B1p83lRaY',
            'tokopedia_url' => 'https://tokopedia.com',
            'tag' => 'topproduk',
            'tags' => [
                'topproduk',
                'kidstoys',
                'collectibles',
                'semuaproduk',
                'katalogmainan',
            ],
            'post_date' => '2026-11-27',
            'summary' => 'Model kit Gunpla High Grade Build Fighters (HGBF) 1/144 Wing Gundam Zero Honoo original Bandai Namco Jepang. Dilengkapi part efek sayap api transparan oranye-merah spektakuler, persenjataan buster rifle & tameng api, sistem perakitan snap-fit presisi tanpa lem, kondisi barang baru gres dan box mulus.',
            'content' => '<div class="space-y-6 text-slate-700 leading-relaxed">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 not-prose my-4">
        <div class="p-4 rounded-2xl bg-orange-50/70 border border-orange-200">
            <h4 class="font-black text-orange-600 text-sm flex items-center gap-2 mb-1.5">
                <span>🔥</span> Desain Sayap Api Honoo Custom
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Varian modifikasi api khusus karya Yuusei Kousaka dari serial Gundam Build Fighters Honoo dengan sayap api transparan oranye spektakuler dan artikulasi dinamis.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200">
            <h4 class="font-black text-[#1677d2] text-sm flex items-center gap-2 mb-1.5">
                <span>⚔️</span> Persenjataan Twin Buster Rifle &amp; Shield
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Dilengkapi Twin Buster Rifle berkekuatan tinggi yang dapat digabungkan atau dipisah, Hyper Beam Saber efek api, dan tameng pelindung bergaya lidah api.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200">
            <h4 class="font-black text-emerald-700 text-sm flex items-center gap-2 mb-1.5">
                <span>🛡️</span> 100% Original Bandai Spirits Japan
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Produk resmi berlisensi Bandai Namco dengan cetakan runner polistirena presisi tinggi, teknologi snap-fit tanpa memerlukan lem, serta artikulasi poliket kokoh.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-purple-50/70 border border-purple-200">
            <h4 class="font-black text-purple-700 text-sm flex items-center gap-2 mb-1.5">
                <span>📦</span> Barang Baru &amp; Kondisi Box Mulus
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Unit 100% baru gres bersegel, part plastik runner di dalam plastik utuh belum dirakit, serta kondisi box luar mulus sangat aman untuk kolektor gunpla.
            </p>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-black text-[#0B1A30] mb-3 flex items-center gap-2">
            <span>📦</span> Isi Dalam Box Kemasan (Fullset Bandai)
        </h3>
        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-700">
            <ul class="space-y-2 list-disc list-inside">
                <li><strong>1x Set Runner Plastik</strong> Model Kit HGBF 1/144 Wing Gundam Zero Honoo (Multi-Color Mold)</li>
                <li><strong>1x Clear Flame Effect Parts</strong> Part Efek Sayap &amp; Bilah Api Oranye Transparan</li>
                <li><strong>1x Set Persenjataan:</strong> Twin Buster Rifle, Beam Saber &amp; Perisai Shield Honoo</li>
                <li><strong>1x Lembar Foil Sticker / Marking Seal</strong> Detail Warna &amp; Mata Kamera Sensor</li>
                <li><strong>1x Buku Panduan Perakitan Manual</strong> Berwarna Resmi Bandai Jepang</li>
                <li><strong>1x Box Luar Kemasan</strong> Original Bandai Namco (Kondisi Mulus Terawat)</li>
            </ul>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-black text-[#0B1A30] mb-3 flex items-center gap-2">
            <span>⚙️</span> Spesifikasi Teknis Produk
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs font-mono">
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Merek</span>
                <span class="font-black text-slate-800">Bandai Namco</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Grade / Lini</span>
                <span class="font-black text-slate-800">High Grade (HGBF)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Skala</span>
                <span class="font-black text-slate-800">1/144 (~13 cm)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Kondisi</span>
                <span class="font-black text-emerald-600">Baru (Box Mulus)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Perakitan</span>
                <span class="font-black text-slate-800">Snap-fit (Harus Dirakit)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Berat Produk</span>
                <span class="font-black text-slate-800">300 gram</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Kategori</span>
                <span class="font-black text-slate-800">Mecha Model &amp; Diecast</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Rekomendasi Usia</span>
                <span class="font-black text-slate-800">15+ / Semua Usia</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Dikirim Dari</span>
                <span class="font-black text-slate-800">Kota Jakarta Barat</span>
            </div>
        </div>
    </div>
</div>',
            'specs' => [
                'Kategori' => 'Collectibles & Hobbies / Mecha Model & Diecast',
                'Judul' => 'Bandai HGBF 1/144 Wing Zero Honoo ORI BANDAI Gundam New Ori Mainan Robot Mainan Gundam Hadiah Ulang Tahun Birthday Gift',
                'Keterangan Judul' => 'Model Kit Gunpla HGBF 1/144 Wing Zero Honoo Original Bandai Spirits Jepang dengan Desain Sayap Api Oranye Transparan Ikonik, Persenjataan Twin Buster Rifle, dan Box Kemasan Mulus Terawat',
                'Harga' => 'Rp 888.888',
                'harga' => '888.888',
                'Beli Langsung' => 'https://s.shopee.co.id/4B1p83lRaY',
                'beli langsung' => 'https://s.shopee.co.id/4B1p83lRaY',
                'tags' => 'topproduk, kidstoys, collectibles, semuaproduk, katalogmainan',
            ],
        ],
        [
            'id' => 4,
            'slug' => 'post-4',
            'aliases' => ['4', 'post-4', 'post4', 'produk-4', 'hot-wheels-f1-2025', 'hot-wheels-premium-formula-1-2025-series'],
            'title' => 'Hot Wheels Premium Formula 1 2025 Series - Mainan Mobil Balap',
            'display_title' => 'Hot Wheels Premium F1 2025',
            'subtitle' => 'Koleksi Diecast Hot Wheels Premium Formula 1 2025 Series Skala 1/64 Real Riders Ban Karet Metal Body Metal Chassis Lengkap Tim Red Bull Ferrari Mercedes McLaren Aston Martin',
            'category_name' => 'Collectibles & Hobbies',
            'category_slug' => 'collectibles',
            'category_url' => 'https://toyspixels.com/collectibles',
            'age' => '3+ / Semua Usia',
            'type' => 'Diecast Premium 1/64',
            'age_type' => '3+/Diecast Premium',
            'price' => '135.920 - Rp 335.820',
            'raw_price' => 135920,
            'original_price' => 'Rp 199.900 - Rp 399.800',
            'discount_badge' => 'DISKON 32% | OFFICIAL HOT WHEELS',
            'rating' => '4.9',
            'sold' => '809 Terjual',
            'reviews_count' => '273',
            'warranty' => '100% Original Hot Wheels',
            'image' => 'images/toys/post-4/1.webp',
            'thumbnail' => 'images/toys/post-4/1.webp',
            'gallery' => [
                'images/toys/post-4/1.webp',
                'images/toys/post-4/2.webp',
                'images/toys/post-4/3.webp',
            ],
            'affiliate_url' => 'https://s.shopee.co.id/7AfX0Dko0S',
            'shopee_url' => 'https://s.shopee.co.id/7AfX0Dko0S',
            'tokopedia_url' => 'https://tokopedia.com',
            'tag' => 'topproduk',
            'tags' => [
                'topproduk',
                'kidstoys',
                'collectibles',
                'semuaproduk',
                'katalogmainan',
                'katalogteknologi',
                'technology',
                'gadget',
                'semua',
                'mainan',
                'produkmainan',
                'produkteknologi',
            ],
            'post_date' => '2026-11-28',
            'summary' => 'Koleksi diecast resmi Hot Wheels Premium Formula 1 2025 Series skala 1/64 original Mattel. Dibuat dengan bodi metal diecast kokoh, sasis metal, livery tim balap F1 resmi (Red Bull, Ferrari, Mercedes-AMG, McLaren, Aston Martin, dll), serta ban karet Real Riders presisi tinggi.',
            'content' => '<div class="space-y-6 text-slate-700 leading-relaxed">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 not-prose my-4">
        <div class="p-4 rounded-2xl bg-red-50/70 border border-red-200">
            <h4 class="font-black text-red-600 text-sm flex items-center gap-2 mb-1.5">
                <span>🏎️</span> Official F1 2025 Team Liveries
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Replika mobil balap Formula 1 musim 2025 berlisensi resmi tim-tim papan atas dunia: Red Bull Racing, Scuderia Ferrari HP, Mercedes-AMG Petronas, McLaren F1, Aston Martin, dan tim lainnya.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200">
            <h4 class="font-black text-amber-700 text-sm flex items-center gap-2 mb-1.5">
                <span>🛞</span> Real Riders Ban Karet &amp; Full Metal
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Konstruksi bodi metal diecast kokoh, sasis metal berbobot mantap khas Hot Wheels Premium, serta ban karet Real Riders compound balap dengan velg aero wheel cover otentik.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200">
            <h4 class="font-black text-[#1677d2] text-sm flex items-center gap-2 mb-1.5">
                <span>🏁</span> Detail Aerodinamika Skala 1/64
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Dilengkapi halo cockpit safety system, front wing dan rear wing presisi, floor diffuser, serta nomor pembalap resmi musim F1 2025 dalam skala kolektor 1/64.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200">
            <h4 class="font-black text-emerald-700 text-sm flex items-center gap-2 mb-1.5">
                <span>🛡️</span> 100% Original Mattel Hot Wheels
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Jaminan produk original resmi Mattel buatan pabrik Thailand dalam kondisi baru gres, cat tampo tajam, dan kemasan blister card Hot Wheels Premium terawat.
            </p>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-black text-[#0B1A30] mb-3 flex items-center gap-2">
            <span>🏎️</span> Jajaran Tim &amp; Mobil Balap F1 2025 Series
        </h3>
        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-700">
            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2 list-disc list-inside">
                <li><strong>Oracle Red Bull Racing:</strong> RB21 (#1 &amp; #22)</li>
                <li><strong>Scuderia Ferrari HP:</strong> SF-25 (#16 &amp; #44)</li>
                <li><strong>Mercedes-AMG Petronas:</strong> W16 (#12 &amp; #63)</li>
                <li><strong>McLaren F1 Team:</strong> MCL39 (#4 &amp; #81)</li>
                <li><strong>Aston Martin Aramco:</strong> AMR25 (#14 &amp; #18)</li>
                <li><strong>BWT Alpine F1 Team:</strong> A525 (#10 &amp; #43)</li>
                <li><strong>Williams Racing:</strong> FW47 (#55 &amp; #23)</li>
                <li><strong>MoneyGram Haas F1:</strong> VF25 (#31 &amp; #87)</li>
                <li><strong>Visa Cash App RB:</strong> VCARB02 (#6 &amp; #30)</li>
                <li><strong>Stake F1 Kick Sauber:</strong> C45 (#27 &amp; #5)</li>
            </ul>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-black text-[#0B1A30] mb-3 flex items-center gap-2">
            <span>⚙️</span> Spesifikasi Teknis Produk
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs font-mono">
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Merek</span>
                <span class="font-black text-slate-800">Hot Wheels (Mattel)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Seri Lini</span>
                <span class="font-black text-slate-800">Premium F1 2025</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Skala</span>
                <span class="font-black text-slate-800">1/64 (~7-8 cm)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Material</span>
                <span class="font-black text-slate-800">Metal Body &amp; Sasis</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Jenis Ban</span>
                <span class="font-black text-emerald-600">Real Riders Karet</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Kondisi</span>
                <span class="font-black text-slate-800">Baru (100% Original)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Asal Produk</span>
                <span class="font-black text-slate-800">Thailand (Mattel)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Berat &amp; Dimensi</span>
                <span class="font-black text-slate-800">300g (14x12x5 cm)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Dikirim Dari</span>
                <span class="font-black text-slate-800">Kota Tangerang</span>
            </div>
        </div>
    </div>
</div>',
            'specs' => [
                'Kategori' => 'Collectibles & Hobbies / Vehicle Model & Diecast',
                'Judul' => 'Hot Wheels Premium Formula 1 2025 Series - Mainan Mobil Balap',
                'Keterangan Judul' => 'Koleksi Diecast Hot Wheels Premium Formula 1 2025 Series Skala 1/64 Real Riders Ban Karet Metal Body Metal Chassis Lengkap Tim Red Bull Ferrari Mercedes McLaren Aston Martin',
                'Harga' => 'Rp 135.920 - Rp 335.820',
                'harga' => '135.920 - 335.820',
                'Beli Langsung' => 'https://s.shopee.co.id/7AfX0Dko0S',
                'beli langsung' => 'https://s.shopee.co.id/7AfX0Dko0S',
                'tags' => 'topproduk, kidstoys, collectibles, semuaproduk, katalogmainan, katalogteknologi',
            ],
        ],
        [
            'id' => 5,
            'slug' => 'post-5',
            'aliases' => ['5', 'post-5', 'post5', 'produk-5', 'huawei-freebuds-se-5-max', 'huawei-freebuds-se-5-max-tws', 'huawei-freebuds-se5-max'],
            'title' => 'HUAWEI FreeBuds SE 5 MAX TWS | 80H Ultra-Long Battery | 52dB Active Noise Cancellation | Hi-Res & LDAC | IP55',
            'display_title' => 'HUAWEI FreeBuds SE 5 MAX',
            'subtitle' => 'TWS HUAWEI FreeBuds SE 5 MAX dengan Daya Tahan Baterai Hingga 80 Jam, 52dB Active Noise Cancellation, Hi-Res Audio & LDAC, AI Call Noise Reduction, serta Rating Tahan Air IP55',
            'category_name' => 'Gadgets & Wearables',
            'category_slug' => 'gadgetswearables',
            'category_url' => 'https://toyspixels.com/gadgetswearables',
            'age' => 'Semua Usia / Audio Gear',
            'type' => 'TWS Earbuds ANC',
            'age_type' => 'Audio Gear/TWS ANC',
            'price' => '449.000',
            'raw_price' => 449000,
            'original_price' => 'Rp 529.000',
            'discount_badge' => 'POTONGAN Rp40RB | HUAWEI OFFICIAL',
            'rating' => '5.0',
            'sold' => '3RB+ Terjual',
            'reviews_count' => '1,2RB',
            'warranty' => 'Garansi Resmi Huawei 12 Bulan',
            'image' => 'images/toys/post-5/1.webp',
            'thumbnail' => 'images/toys/post-5/1.webp',
            'gallery' => [
                'images/toys/post-5/1.webp',
                'images/toys/post-5/2.webp',
                'images/toys/post-5/3.webp',
                'images/toys/post-5/4.webp',
                'images/toys/post-5/5.webp',
                'images/toys/post-5/6.webp',
                'images/toys/post-5/7.webp',
                'images/toys/post-5/8.webp',
            ],
            'affiliate_url' => 'https://s.shopee.co.id/6fjGPnW3uz',
            'shopee_url' => 'https://s.shopee.co.id/6fjGPnW3uz',
            'tokopedia_url' => 'https://tokopedia.com',
            'tag' => 'topproduk',
            'tags' => [
                'topproduk',
                'top produk',
                'gadgets',
                'gadgetswearables',
                'gadget',
                'semuaproduk',
                'katalogteknologi',
                'technology',
                'teknologi',
                'produkteknologi',
                'semua',
            ],
            'post_date' => '2026-11-29',
            'summary' => 'HUAWEI FreeBuds SE 5 MAX TWS original Huawei Official Store dengan daya tahan baterai hingga 80 jam pemakaian, Active Noise Cancellation (ANC) peredam bising hingga 52 dB, sertifikasi audio Hi-Res Wireless dengan codec LDAC, rating tahan air dan debu IP55, serta dukungan garansi resmi Huawei 12 bulan.',
            'content' => '<div class="space-y-6 text-slate-700 leading-relaxed">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 not-prose my-4">
        <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200">
            <h4 class="font-black text-[#1677d2] text-sm flex items-center gap-2 mb-1.5">
                <span>🔋</span> 80 Jam Ultra-Long Battery Life
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Daya tahan baterai super awet hingga 80 jam pemutaran total bersama casing pengisi daya. Dilengkapi fitur fast charging Type-C siap menemani aktivitas Anda sepanjang minggu tanpa khawatir kehabisan daya.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-purple-50/70 border border-purple-200">
            <h4 class="font-black text-purple-700 text-sm flex items-center gap-2 mb-1.5">
                <span>🔇</span> 52dB Active Noise Cancellation
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Teknologi peredam bising aktif (ANC) cerdas hingga 52 dB yang efektif menyaring suara bising di transportasi umum, kafe, kantor, maupun area luar ruangan yang ramai secara instan.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200">
            <h4 class="font-black text-amber-700 text-sm flex items-center gap-2 mb-1.5">
                <span>🎵</span> Hi-Res Wireless Audio &amp; LDAC
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Kualitas suara fidelitas tinggi bersertifikasi Hi-Res Audio Wireless dengan dukungan codec LDAC resolusi tinggi untuk dentuman bass bertenaga, vokal jernih, dan treble detail tanpa distorsi.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200">
            <h4 class="font-black text-emerald-700 text-sm flex items-center gap-2 mb-1.5">
                <span>🛡️</span> Garansi Resmi 12 Bulan &amp; Lost Worry Free
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Jaminan 100% Original Huawei Official Store dengan 12 bulan garansi produsen resmi, sertifikasi tahan air &amp; debu IP55, serta program Lost Worry Free diskon 50% penggantian unit earbud.
            </p>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-black text-[#0B1A30] mb-3 flex items-center gap-2">
            <span>🎁</span> Benefit &amp; Keunggulan Eksklusif Huawei Official
        </h3>
        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-700 space-y-2">
            <div class="flex items-start gap-2">
                <span class="text-emerald-600 font-bold">✓</span>
                <span><strong>1 Tahun Lost Worry Free:</strong> Jika salah satu earbud hilang, Anda berhak membeli earbud pengganti resmi dengan diskon 50%.</span>
            </div>
            <div class="flex items-start gap-2">
                <span class="text-emerald-600 font-bold">✓</span>
                <span><strong>AI Call Noise Cancellation:</strong> Panggilan suara super jernih dengan algoritma AI yang memfilter kebisingan angin dan latar belakang.</span>
            </div>
            <div class="flex items-start gap-2">
                <span class="text-emerald-600 font-bold">✓</span>
                <span><strong>Dual Device Connection:</strong> Sambungkan ke smartphone, tablet, atau laptop secara bersamaan dan beralih otomatis tanpa repot re-pairing.</span>
            </div>
            <div class="flex items-start gap-2">
                <span class="text-emerald-600 font-bold">✓</span>
                <span><strong>Promo Cicilan 0%:</strong> Dukungan pembayaran fleksibel SPayLater hingga tenor 3 bulan dengan bunga 0%.</span>
            </div>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-black text-[#0B1A30] mb-3 flex items-center gap-2">
            <span>⚙️</span> Spesifikasi Teknis Produk
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs font-mono">
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Merek</span>
                <span class="font-black text-slate-800">HUAWEI</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Model</span>
                <span class="font-black text-slate-800">FreeBuds SE 5 MAX</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Konektivitas</span>
                <span class="font-black text-slate-800">Bluetooth 5.3 Wireless</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Fitur ANC</span>
                <span class="font-black text-emerald-600">Active Noise (52 dB)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Codec Audio</span>
                <span class="font-black text-slate-800">Hi-Res Audio &amp; LDAC</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Daya Baterai</span>
                <span class="font-black text-emerald-600">Hingga 80 Jam Total</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Pilihan Warna</span>
                <span class="font-black text-slate-800">MAX Aura / Chill / Clean</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Ketahanan Air</span>
                <span class="font-black text-slate-800">IP55 Dust &amp; Water</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Kompatibilitas</span>
                <span class="font-black text-slate-800">Android, iOS, PC, Laptop</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Masa Garansi</span>
                <span class="font-black text-slate-800">12 Bulan Produsen</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Kondisi</span>
                <span class="font-black text-slate-800">Baru (100% Original)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Dikirim Dari</span>
                <span class="font-black text-slate-800">Kota Tangerang</span>
            </div>
        </div>
    </div>
</div>',
            'specs' => [
                'Kategori' => 'Handphone & Aksesoris / Audio Handphone / Earphone, Headphone & Headset',
                'Judul' => 'HUAWEI FreeBuds SE 5 MAX TWS | 80H Ultra-Long Battery | 52dB Active Noise Cancellation | Hi-Res & LDAC | IP55',
                'Keterangan Judul' => 'TWS HUAWEI FreeBuds SE 5 MAX dengan Daya Tahan Baterai Hingga 80 Jam, 52dB Active Noise Cancellation, Hi-Res Audio & LDAC, AI Call Noise Reduction, serta Rating Tahan Air IP55',
                'Harga' => 'Rp 449.000',
                'harga' => '449.000',
                'Beli Langsung' => 'https://s.shopee.co.id/6fjGPnW3uz',
                'beli langsung' => 'https://s.shopee.co.id/6fjGPnW3uz',
                'tags' => 'topproduk, gadgets, semuaproduk, katalogteknologi',
            ],
        ],
        [
            'id' => 6,
            'slug' => 'post-6',
            'aliases' => ['6', 'post-6', 'post6', 'produk-6', 'jurassic-world-rebirth-distortus-rex', 'jurassic-world-distortus-rex', 'distortus-rex'],
            'title' => "Jurassic World Rebirth Distortus Rex Rumble'n Rampage - Mainan Action Figure",
            'display_title' => 'Jurassic World Distortus Rex',
            'subtitle' => "Action Figure Jurassic World Distortus Rex Rumble'n Rampage dengan Efek Suara Mengaum Dinamis, Artikulasi Penuh, Pahatan Realistis, dan Ukuran Raksasa 56 cm Original Mattel",
            'category_name' => 'Collectibles & Hobbies',
            'category_slug' => 'collectibles',
            'category_url' => 'https://toyspixels.com/collectibles',
            'age' => '4+ / Kolektor',
            'type' => 'Action Figure Dino',
            'age_type' => '4+/Action Figure',
            'price' => '1.399.900',
            'raw_price' => 1399900,
            'original_price' => 'Rp 1.599.000',
            'discount_badge' => 'CICILAN 0% | 100% ORI MATTEL',
            'rating' => '4.9',
            'sold' => '204 Terjual',
            'reviews_count' => '94',
            'warranty' => '100% Original Mattel',
            'image' => 'images/toys/post-6/1.webp',
            'thumbnail' => 'images/toys/post-6/1.webp',
            'gallery' => [
                'images/toys/post-6/1.webp',
                'images/toys/post-6/2.webp',
                'images/toys/post-6/3.webp',
                'images/toys/post-6/4.webp',
                'images/toys/post-6/5.webp',
            ],
            'affiliate_url' => 'https://s.shopee.co.id/6q2gdnN6ym',
            'shopee_url' => 'https://s.shopee.co.id/6q2gdnN6ym',
            'tokopedia_url' => 'https://tokopedia.com',
            'tag' => 'topproduk',
            'tags' => [
                'topproduk',
                'top produk',
                'kidstoys',
                'collectibles',
                'gamespuzzles',
                'semuaproduk',
                'katalogmainan',
                'produkmainan',
                'semua',
                'mainan',
            ],
            'post_date' => '2026-11-30',
            'summary' => "Action figure Jurassic World Rebirth Distortus Rex Rumble'n Rampage original Mattel. Dilengkapi fitur efek suara mengaum & menggeram dinamis, pahatan tekstur kulit otentik, artikulasi gerak dinamis untuk pose pertempuran sengit, serta ukuran jumbo 56 cm siap melengkapi koleksi Jurassic World anak dan kolektor.",
            'content' => '<div class="space-y-6 text-slate-700 leading-relaxed">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 not-prose my-4">
        <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200">
            <h4 class="font-black text-amber-700 text-sm flex items-center gap-2 mb-1.5">
                <span>🦖</span> Movie Feature Villain Dino (Distortus Rex)
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Menghadirkan sosok dinosaurus penjahat paling mengancam dan ikonik dari semesta Jurassic World dengan detail pahatan kulit realistis, warna tajam, dan visual intimidatif.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-red-50/70 border border-red-200">
            <h4 class="font-black text-red-600 text-sm flex items-center gap-2 mb-1.5">
                <span>🔊</span> Dynamic Roar &amp; Rampage Sound Effects
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Dilengkapi speaker internal dengan efek suara mengaum dan geraman garang yang menggelegar saat diaktifkan, memberikan sensasi pertempuran dinosaurus yang imersif.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200">
            <h4 class="font-black text-[#1677d2] text-sm flex items-center gap-2 mb-1.5">
                <span>🦾</span> Full Articulation &amp; Battle Action
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Sendi artikulasi fleksibel pada rahang bergigi tajam, lengan, kaki kokoh, dan ekor penyeimbang, memungkinkan beragam pose aksi laga dinosaurus yang dramatis.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200">
            <h4 class="font-black text-emerald-700 text-sm flex items-center gap-2 mb-1.5">
                <span>🛡️</span> 100% Original Mattel Official Shop
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Jaminan produk asli berlisensi resmi Mattel dalam kemasan baru dan mulus. Material plastik tebal berstandar SNI yang kokoh serta awet untuk permainan aktif anak maupun pajangan kolektor.
            </p>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-black text-[#0B1A30] mb-3 flex items-center gap-2">
            <span>✨</span> Fitur Unggulan Jurassic World Rumble\'n Rampage
        </h3>
        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-700 space-y-2">
            <div class="flex items-start gap-2">
                <span class="text-emerald-600 font-bold">✓</span>
                <span><strong>Ukuran Jumbo Spektakuler:</strong> Dimensi panjang mencapai 56 cm dengan tinggi 25 cm, memberikan impresi dinosaurus predator raksasa yang perkasa.</span>
            </div>
            <div class="flex items-start gap-2">
                <span class="text-emerald-600 font-bold">✓</span>
                <span><strong>Interaktif &amp; Edukatif:</strong> Merangsang imajinasi anak dalam reka adegan petualangan prasejarah dan pertarungan antar-dinosaurus legendaris.</span>
            </div>
            <div class="flex items-start gap-2">
                <span class="text-emerald-600 font-bold">✓</span>
                <span><strong>Kemudahan Transaksi &amp; Cicilan 0%:</strong> Mendukung cicilan fleksibel 24x mulai Rp 58.329/bulan dengan proteksi kerusakan Shopee.</span>
            </div>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-black text-[#0B1A30] mb-3 flex items-center gap-2">
            <span>⚙️</span> Spesifikasi Teknis Produk
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs font-mono">
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Merek</span>
                <span class="font-black text-slate-800">Mattel (Jurassic World)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Lini Seri</span>
                <span class="font-black text-slate-800">Rebirth Feature Dino</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Karakter</span>
                <span class="font-black text-slate-800">Distortus Rex Rampage</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Fitur Suara</span>
                <span class="font-black text-emerald-600">Ya (Mengaum &amp; Geram)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Dimensi (P x L x T)</span>
                <span class="font-black text-slate-800">56 x 12 x 25 cm</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Material</span>
                <span class="font-black text-slate-800">ABS / PVC Tebal &amp; Awet</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Kondisi</span>
                <span class="font-black text-slate-800">Baru (100% Original)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Stok Tersedia</span>
                <span class="font-black text-slate-800">60 Unit</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Rekomendasi Usia</span>
                <span class="font-black text-slate-800">4 Tahun ke Atas</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Jaminan</span>
                <span class="font-black text-emerald-600">100% Original Mattel</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Toko Resmi</span>
                <span class="font-black text-slate-800">Mattel Official Shop</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Dikirim Dari</span>
                <span class="font-black text-slate-800">Kota Tangerang</span>
            </div>
        </div>
    </div>
</div>',
            'specs' => [
                'Kategori' => 'Collectibles & Hobbies / Action Figure',
                'Judul' => "Jurassic World Rebirth Distortus Rex Rumble'n Rampage - Mainan Action Figure",
                'Keterangan Judul' => "Action Figure Jurassic World Distortus Rex Rumble'n Rampage dengan Efek Suara Mengaum Dinamis, Artikulasi Penuh, Pahatan Realistis, dan Ukuran Raksasa 56 cm Original Mattel",
                'Harga' => 'Rp 1.399.900',
                'harga' => '1.399.900',
                'Beli Langsung' => 'https://s.shopee.co.id/6q2gdnN6ym',
                'beli langsung' => 'https://s.shopee.co.id/6q2gdnN6ym',
                'tags' => 'topproduk, kidstoys, collectibles, gamespuzzles, semuaproduk, katalogmainan',
            ],
        ],
        [
            'id' => 7,
            'slug' => 'post-7',
            'aliases' => ['7', 'post-7', 'post7', 'produk-7', 'kartu-pokemon-360pcs', 'kartu-pokemon-booster-box', 'pokemon-tcg-booster-box', 'kartu-pokemon-koleksi'],
            'title' => '360Pcs Kartu Pokemon TCG Booster Box Koleksi Kartu Pokemon Cards',
            'display_title' => 'Kartu Pokemon Booster Box 360Pcs',
            'subtitle' => 'Satu Kotak Booster Box Kartu Koleksi Pokemon TCG Isi 360 Kartu (36 Pack x 10 Kartu) Versi Bahasa Inggris Hologram Foil Beragam Seri Populer Siap Battle & Koleksi',
            'category_name' => 'Games & Puzzles',
            'category_slug' => 'gamespuzzles',
            'category_url' => 'https://toyspixels.com/gamespuzzles',
            'age' => '6+ / Semua Usia',
            'type' => 'Trading Card Game',
            'age_type' => '6+/Trading Card Game',
            'price' => '112.400',
            'raw_price' => 112400,
            'original_price' => 'Rp 149.000',
            'discount_badge' => 'POTONGAN 8% | BEST SELLER',
            'rating' => '4.6',
            'sold' => '2RB+ Terjual',
            'reviews_count' => '385',
            'warranty' => '100% Produk Baru & Segel Box',
            'image' => 'images/toys/post-7/1.webp',
            'thumbnail' => 'images/toys/post-7/1.webp',
            'gallery' => [
                'images/toys/post-7/1.webp',
                'images/toys/post-7/2.webp',
                'images/toys/post-7/3.webp',
                'images/toys/post-7/4.webp',
                'images/toys/post-7/5.webp',
                'images/toys/post-7/6.webp',
                'images/toys/post-7/7.webp',
                'images/toys/post-7/8.webp',
            ],
            'affiliate_url' => 'https://s.shopee.co.id/7fbnfEhQMU',
            'shopee_url' => 'https://s.shopee.co.id/7fbnfEhQMU',
            'tokopedia_url' => 'https://tokopedia.com',
            'tag' => 'topproduk',
            'tags' => [
                'topproduk',
                'top produk',
                'kidstoys',
                'collectibles',
                'gamespuzzles',
                'semuaproduk',
                'katalogmainan',
                'produkmainan',
                'semua',
                'mainan',
            ],
            'post_date' => '2026-12-01',
            'summary' => 'Booster Box kartu Pokemon Trading Card Game (TCG) koleksi lengkap isi 360 kartu (36 booster pack, masing-masing berisi 10 kartu). Menampilkan kartu foil hologram mengkilap, karakter legendaris Pokemon, ukuran standar 8.8 x 6.3 cm dalam kondisi baru dan segel kotak utuh siap dimainkan bersama teman atau disimpan rapi dalam binder koleksi.',
            'content' => '<div class="space-y-6 text-slate-700 leading-relaxed">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 not-prose my-4">
        <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200">
            <h4 class="font-black text-amber-700 text-sm flex items-center gap-2 mb-1.5">
                <span>🃏</span> 360 Pcs Kartu Jumbo Booster Box
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Isi kotak sangat melimpah sebanyak 36 booster pack, di mana setiap pack berisi 10 kartu (total 360 kartu), memberikan kepuasan gacha unboxing maksimal.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200">
            <h4 class="font-black text-[#1677d2] text-sm flex items-center gap-2 mb-1.5">
                <span>✨</span> Hologram Foil &amp; Artwork Tajam
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Menghadirkan kartu hologram berkilau dengan cetakan warna cerah beresolusi tinggi, menampilkan aneka Pokemon legendaris, VMAX, GX, dan Mega Evolution.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-purple-50/70 border border-purple-200">
            <h4 class="font-black text-purple-700 text-sm flex items-center gap-2 mb-1.5">
                <span>⚔️</span> Siap Battle TCG &amp; Koleksi Binder
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Ukuran kartu standar TCG 8.8 x 6.3 cm yang pas dimasukkan ke sleeve kartu dan binder koleksi, seru dimainkan duel strategi bersama teman maupun keluarga.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200">
            <h4 class="font-black text-emerald-700 text-sm flex items-center gap-2 mb-1.5">
                <span>📦</span> Kemasan Sealed Box Baru Tersegel
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Dikemas dalam kotak segel plastik pabrik yang rapi dan aman, menjamin keaslian paket kartu masih gres saat tiba di tangan Anda.
            </p>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-black text-[#0B1A30] mb-3 flex items-center gap-2">
            <span>🎁</span> Keunggulan Paket Kartu Pokemon 360 Pcs
        </h3>
        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-700 space-y-2">
            <div class="flex items-start gap-2">
                <span class="text-emerald-600 font-bold">✓</span>
                <span><strong>Variasi Seri Lengkap:</strong> Tersedia aneka pilihan seri populer seperti SUN, EVOL, DAR, BAT, SHI, Mega Evolution, dan Phantasmal Flames.</span>
            </div>
            <div class="flex items-start gap-2">
                <span class="text-emerald-600 font-bold">✓</span>
                <span><strong>Media Belajar &amp; Sosialisasi:</strong> Melatih ketangkasan strategi, membaca teks bahasa Inggris interaktif, dan mempererat pertemanan.</span>
            </div>
            <div class="flex items-start gap-2">
                <span class="text-emerald-600 font-bold">✓</span>
                <span><strong>Promo Diskon Bertingkat:</strong> Beli kombo lebih hemat dengan voucher toko potongan hingga 8% serta opsi paket diskon bundling.</span>
            </div>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-black text-[#0B1A30] mb-3 flex items-center gap-2">
            <span>⚙️</span> Spesifikasi Teknis Produk
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs font-mono">
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Kategori</span>
                <span class="font-black text-slate-800">Trading Card Game (TCG)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Total Kartu</span>
                <span class="font-black text-slate-800">360 Kartu (36 Pack)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Isi Per Pack</span>
                <span class="font-black text-slate-800">10 Lembar Kartu</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Ukuran Kartu</span>
                <span class="font-black text-slate-800">8.8 x 6.3 cm (Standar)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Bahasa</span>
                <span class="font-black text-slate-800">Bahasa Inggris (English)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Finishing</span>
                <span class="font-black text-emerald-600">Foil Holographic Shimmer</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Kondisi</span>
                <span class="font-black text-slate-800">Baru (Sealed Box)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Rekomendasi Usia</span>
                <span class="font-black text-slate-800">6 Tahun ke Atas</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Toko Penjual</span>
                <span class="font-black text-slate-800">miumiumall (Shopee)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Rating &amp; Ulasan</span>
                <span class="font-black text-amber-600">⭐ 4.6 (385 Penilaian)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Jumlah Terjual</span>
                <span class="font-black text-emerald-600">2RB+ Terjual</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Dikirim Dari</span>
                <span class="font-black text-slate-800">Kab. Tangerang</span>
            </div>
        </div>
    </div>
</div>',
            'specs' => [
                'Kategori' => 'Games & Puzzles / Mainan Kartu & Board Game',
                'Judul' => '360Pcs Kartu Pokemon TCG Booster Box Koleksi Kartu Pokemon Cards',
                'Keterangan Judul' => 'Satu Kotak Booster Box Kartu Koleksi Pokemon TCG Isi 360 Kartu (36 Pack x 10 Kartu) Versi Bahasa Inggris Hologram Foil Beragam Seri Populer Siap Battle & Koleksi',
                'Harga' => 'Rp 112.400',
                'harga' => '112.400',
                'Beli Langsung' => 'https://s.shopee.co.id/7fbnfEhQMU',
                'beli langsung' => 'https://s.shopee.co.id/7fbnfEhQMU',
                'tags' => 'topproduk, kidstoys, collectibles, gamespuzzles, semuaproduk, katalogmainan',
            ],
        ],
        [
            'id' => 8,
            'slug' => 'post-8',
            'aliases' => ['8', 'post-8', 'post8', 'produk-8', 'printer-thermal-bluetooth-58mm', 'pos58b-thermal-printer', 'mini-printer-thermal-bluetooth', 'printer-bluetooth-58mm'],
            'title' => 'FREE 3 Roll Printer Thermal Bluetooth 58mm Portable Mini POS58B USB & Wireless',
            'display_title' => 'Printer Thermal Bluetooth 58mm POS58B',
            'subtitle' => 'Mini Printer Thermal Kasir 58mm USB + Bluetooth Kompatibel Android, iOS & Windows, Gratis 3 Roll Kertas Thermal, Support Cash Drawer RJ11 & Semua Aplikasi POS/PPOB',
            'category_name' => 'Gadgets & Wearables',
            'category_slug' => 'gadgetswearables',
            'category_url' => 'https://toyspixels.com/gadgetswearables',
            'age' => 'Bisnis & Kasir',
            'type' => 'Thermal Printer 58mm',
            'age_type' => 'Bisnis & Kasir/Thermal Printer 58mm',
            'price' => '84.000 - Rp 350.786',
            'raw_price' => 84000,
            'original_price' => 'Rp 144.000 - Rp 780.000',
            'discount_badge' => 'DISKON 56% | FREE 3 ROLL',
            'rating' => '4.9',
            'sold' => '10RB+ Terjual',
            'reviews_count' => '29,9RB',
            'warranty' => 'Garansi Supplier 12 Bulan',
            'image' => 'images/toys/post-8/1.webp',
            'thumbnail' => 'images/toys/post-8/1.webp',
            'gallery' => [
                'images/toys/post-8/1.webp',
                'images/toys/post-8/2.webp',
                'images/toys/post-8/3.webp',
                'images/toys/post-8/4.webp',
                'images/toys/post-8/5.webp',
                'images/toys/post-8/6.webp',
            ],
            'affiliate_url' => 'https://s.shopee.co.id/1W1BiPuKeM',
            'shopee_url' => 'https://s.shopee.co.id/1W1BiPuKeM',
            'tokopedia_url' => 'https://tokopedia.com',
            'tag' => 'produkteknologi',
            'tags' => [
                'gadgets',
                'gadgetswearables',
                'gadget',
                'semuaproduk',
                'katalogteknologi',
                'technology',
                'teknologi',
                'produkteknologi',
                'semua',
            ],
            'post_date' => '2026-12-02',
            'summary' => 'Printer kasir thermal 58mm POS58B tanpa tinta dengan koneksi ganda USB + Bluetooth untuk Android, iOS, dan Windows. Bonus 3 roll kertas thermal, kecepatan cetak tinggi 90mm/s beresolusi 203 dpi, dilengkapi port RJ11 untuk laci uang (Cash Drawer), kompatibel dengan puluhan aplikasi POS & PPOB, serta garansi supplier 12 bulan.',
            'content' => '<div class="space-y-6 text-slate-700 leading-relaxed">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 not-prose my-4">
        <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200">
            <h4 class="font-black text-[#1677d2] text-sm flex items-center gap-2 mb-1.5">
                <span>📡</span> Koneksi Ganda Bluetooth &amp; USB
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Mendukung cetak struk nirkabel langsung dari smartphone Android maupun iPhone (iOS) via Bluetooth (sandi default: 0000), serta koneksi stabil ke PC/laptop Windows melalui port USB.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200">
            <h4 class="font-black text-emerald-700 text-sm flex items-center gap-2 mb-1.5">
                <span>⚡</span> Cetak Cepat 90mm/s Tanpa Tinta
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Menggunakan teknologi Thermal Line Printing beresolusi 203 dpi dengan print head berperforma tinggi (usia cetak hingga 50 km), hemat biaya operasional tanpa perlu isi ulang tinta atau pita.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200">
            <h4 class="font-black text-amber-700 text-sm flex items-center gap-2 mb-1.5">
                <span>🧾</span> Bonus Gratis 3 Roll Kertas 58mm
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Siap langsung pakai untuk cetak struk belanja, resi, tiket, hingga barcode 1D &amp; 2D dengan lebar kertas 57,5 &plusmn; 0,5 mm dan bonus 3 roll kertas thermal dalam paket penjualan.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-purple-50/70 border border-purple-200">
            <h4 class="font-black text-purple-700 text-sm flex items-center gap-2 mb-1.5">
                <span>🔌</span> Port RJ11 Cash Drawer &amp; POS/ESC
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Dilengkapi colokan RJ11 (DC 9V/2A) untuk terhubung otomatis ke laci uang kasir (Cash Drawer) serta kompatibel dengan standar perintah cetak POS/ESC untuk bisnis retail, restoran, dan UMKM.
            </p>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-black text-[#0B1A30] mb-3 flex items-center gap-2">
            <span>📦</span> Kelengkapan Paket &amp; Catatan Pemakaian
        </h3>
        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-700 space-y-2">
            <div class="flex items-start gap-2">
                <span class="text-emerald-600 font-bold">✓</span>
                <span><strong>Isi Dalam Box:</strong> 1x Unit Printer Thermal POS58B, 1x Adaptor Listrik, 1x Kabel USB, 3x Roll Kertas Thermal 58mm, dan 1x User Manual.</span>
            </div>
            <div class="flex items-start gap-2">
                <span class="text-emerald-600 font-bold">✓</span>
                <span><strong>Daya Listrik Langsung:</strong> Model POS58B ini tidak menggunakan baterai tanam sehingga harus dicolok listrik langsung (DC 9V/2A), ideal untuk meja kasir yang aktif sepanjang hari.</span>
            </div>
            <div class="flex items-start gap-2">
                <span class="text-emerald-600 font-bold">✓</span>
                <span><strong>Kompatibel Puluhan Aplikasi Kasir &amp; PPOB:</strong> MokaPOS, Majoo, Pawoon, Olsera, Qasir, Gobiz, Kasir Pintar, Loyverse (Android), NutaPos, iPOS 4 &amp; 5, iReap POS, Mitra Shopee, BRILink, Payfazz, Fastpay, MPosPAY, dan aplikasi POS populer lainnya.</span>
            </div>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-black text-[#0B1A30] mb-3 flex items-center gap-2">
            <span>⚙️</span> Spesifikasi Teknis Produk
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs font-mono">
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Model / Jenis</span>
                <span class="font-black text-slate-800">POS58B Thermal Printer</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Metode Cetak</span>
                <span class="font-black text-slate-800">Thermal Line (Tanpa Tinta)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Kecepatan Cetak</span>
                <span class="font-black text-emerald-600">90 mm/s (90 ppm)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Resolusi Cetak</span>
                <span class="font-black text-slate-800">203 dpi (384 dots/line)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Ukuran Kertas</span>
                <span class="font-black text-slate-800">58mm (Cetak Max 48mm)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Koneksi / Interface</span>
                <span class="font-black text-slate-800">USB + Bluetooth + RJ11</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Kompatibilitas OS</span>
                <span class="font-black text-slate-800">Android, iOS &amp; Windows</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Daya &amp; Cash Drawer</span>
                <span class="font-black text-slate-800">DC 9V / 2A (Direct Power)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Dimensi &amp; Berat</span>
                <span class="font-black text-slate-800">18.2 x 12.6 x 13.5 cm (580g)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Support Barcode</span>
                <span class="font-black text-emerald-600">1D &amp; 2D (Borderless)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Masa Garansi</span>
                <span class="font-black text-emerald-600">12 Bulan (Garansi Supplier)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Dikirim Dari</span>
                <span class="font-black text-slate-800">Kota Jakarta Barat</span>
            </div>
        </div>
    </div>
</div>',
            'specs' => [
                'Kategori' => 'Komputer & Aksesoris / Printer & Scanner / Printer Thermal & Barcode',
                'Judul' => 'FREE 3 Roll Printer Thermal Bluetooth 58mm Portable Mini POS58B USB & Wireless',
                'Keterangan Judul' => 'Mini Printer Thermal Kasir 58mm USB + Bluetooth Kompatibel Android, iOS & Windows, Gratis 3 Roll Kertas Thermal, Support Cash Drawer RJ11 & Semua Aplikasi POS/PPOB',
                'Harga' => 'Rp 84.000 - Rp 350.786',
                'harga' => '84.000 - Rp 350.786',
                'Beli Langsung' => 'https://s.shopee.co.id/1W1BiPuKeM',
                'beli langsung' => 'https://s.shopee.co.id/1W1BiPuKeM',
                'tags' => 'gadgets, semuaproduk, katalogteknologi',
            ],
        ],
        [
            'id' => 9,
            'slug' => 'post-9',
            'aliases' => ['9', 'post-9', 'post9', 'produk-9', 'osmo-pocket-3-dj02', 'dj02-pocket-gimbal-camera', 'pocket-gimbal-camera-4k'],
            'title' => 'Osmo Pocket 3 DJ02 Pocket Gimbal Camera 4K HD 360° Rotating Lens Vlog Action Cam',
            'display_title' => 'Osmo Pocket 3 DJ02 Pocket Gimbal 4K',
            'subtitle' => 'Kamera Vlog Gimbal Saku DJ02 4K HD dengan Lensa Putar 360°, Layar Putar 2.0 Inci, Built-in Flash, Baterai 2000 mAh, Support MicroSD 128GB & Paket Mini Tripod Combo',
            'category_name' => 'Gadgets & Wearables',
            'category_slug' => 'gadgetswearables',
            'category_url' => 'https://toyspixels.com/gadgetswearables',
            'age' => 'Kreator & Vlog',
            'type' => 'Pocket Gimbal Camera',
            'age_type' => 'Kreator & Vlog/Pocket Gimbal Camera',
            'price' => '732.493',
            'raw_price' => 732493,
            'original_price' => 'Rp 1.860.000',
            'discount_badge' => 'DISKON 61% | CICILAN 0%',
            'rating' => '3.8',
            'sold' => '13 Terjual',
            'reviews_count' => '9',
            'warranty' => '15 Hari Pengembalian & Garansi 1 Tahun',
            'image' => 'images/toys/post-9/1.webp',
            'thumbnail' => 'images/toys/post-9/1.webp',
            'gallery' => [
                'images/toys/post-9/1.webp',
                'images/toys/post-9/2.webp',
                'images/toys/post-9/3.webp',
                'images/toys/post-9/4.webp',
                'images/toys/post-9/5.webp',
                'images/toys/post-9/6.webp',
                'images/toys/post-9/7.webp',
                'images/toys/post-9/8.webp',
                'images/toys/post-9/9.webp',
            ],
            'affiliate_url' => 'https://s.shopee.co.id/AKcf9qYRYS',
            'shopee_url' => 'https://s.shopee.co.id/AKcf9qYRYS',
            'tokopedia_url' => 'https://tokopedia.com',
            'tag' => 'produkteknologi',
            'tags' => [
                'gadgets',
                'gadgetswearables',
                'gadget',
                'semuaproduk',
                'katalogteknologi',
                'technology',
                'teknologi',
                'produkteknologi',
                'semua',
            ],
            'post_date' => '2026-12-03',
            'summary' => 'Kamera vlog pocket gimbal portabel DJ02 dengan lensa putar 360°, layar putar 2.0 inci untuk mode horizontal maupun vertikal, perekaman video 4K HD (3840x2160) & 1080p, lampu flash bawaan, baterai besar 2000 mAh, Bluetooth 5.2, dukungan microSD hingga 128GB, serta paket lengkap dengan Mini Tripod dan Wrist Strap.',
            'content' => '<div class="space-y-6 text-slate-700 leading-relaxed">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 not-prose my-4">
        <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200">
            <h4 class="font-black text-[#1677d2] text-sm flex items-center gap-2 mb-1.5">
                <span>🎥</span> Lensa Putar 360° &amp; Video 4K HD
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Lensa dapat diputar fleksibel 360° tanpa blind spot dengan fitur Constant Focus serta perekaman tajam resolusi 4K (3840×2160) dan 1080p dalam format MP4 (H.264/HEVC).
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-purple-50/70 border border-purple-200">
            <h4 class="font-black text-purple-700 text-sm flex items-center gap-2 mb-1.5">
                <span>📱</span> Layar Putar 2.0 Inci &amp; Built-in Flash
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Dilengkapi layar 2.0 inci yang dapat diputar cepat untuk framing vlog vertikal/horizontal serta lampu flash terintegrasi dan pilihan filter warna instan sekali klik.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200">
            <h4 class="font-black text-emerald-700 text-sm flex items-center gap-2 mb-1.5">
                <span>🔋</span> Baterai Jumbo 2000 mAh LiPo
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Kapasitas baterai internal 2000 mAh (10.01 Wh / 7.70 V) siap menemani sesi perekaman vlog panjang dan pengisian praktis lewat kabel USB Type-C to Type-C PD.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200">
            <h4 class="font-black text-amber-700 text-sm flex items-center gap-2 mb-1.5">
                <span>💾</span> MicroSD hingga 128GB &amp; Bluetooth 5.2
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Mendukung kartu microSD berkecepatan tinggi hingga 128GB (rekomendasi SanDisk Extreme Pro V30 / Kingston Canvas Go!Plus) dengan koneksi Bluetooth 5.2 stabil.
            </p>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-black text-[#0B1A30] mb-3 flex items-center gap-2">
            <span>📦</span> Kelengkapan Paket Vlog Combo (Di Dalam Dus)
        </h3>
        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-700 space-y-2">
            <div class="flex items-start gap-2">
                <span class="text-emerald-600 font-bold">✓</span>
                <span><strong>Isi Paket Lengkap:</strong> 1x Unit Pocket Gimbal Camera DJ02, 1x Kabel Type-C to Type-C PD, 1x Mini Tripod, 1x Wrist Strap, dan 1x Quick Start Guide.</span>
            </div>
            <div class="flex items-start gap-2">
                <span class="text-emerald-600 font-bold">✓</span>
                <span><strong>Desain Saku Ringkas &amp; Ringan:</strong> Dimensi kompak 134.3 × 35.5 × 35 mm dalam pilihan warna Black dan White, mudah dibawa bepergian untuk konten travel &amp; daily vlog.</span>
            </div>
            <div class="flex items-start gap-2">
                <span class="text-emerald-600 font-bold">✓</span>
                <span><strong>Kemudahan Transaksi &amp; Proteksi:</strong> Mendukung cicilan 0% hingga 24x mulai Rp 30.521/bulan, jaminan 15 hari pengembalian, serta proteksi elektronik Shopee.</span>
            </div>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-black text-[#0B1A30] mb-3 flex items-center gap-2">
            <span>⚙️</span> Spesifikasi Teknis Produk
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs font-mono">
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Model</span>
                <span class="font-black text-slate-800">DJ02 Pocket Gimbal 3</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Layar</span>
                <span class="font-black text-slate-800">2.0" Rotating Screen</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Resolusi Video</span>
                <span class="font-black text-emerald-600">4K (3840×2160) &amp; 1080p</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Format Video</span>
                <span class="font-black text-slate-800">MP4 (H.264 / HEVC)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Lensa &amp; Flash</span>
                <span class="font-black text-slate-800">360° Rotating + Flash</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Konektivitas</span>
                <span class="font-black text-slate-800">Bluetooth 5.2 &amp; USB-C</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Memori Eksternal</span>
                <span class="font-black text-slate-800">MicroSD hingga 128 GB</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Baterai Internal</span>
                <span class="font-black text-emerald-600">LiPo 2000 mAh (10.01 Wh)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Dimensi Unit</span>
                <span class="font-black text-slate-800">134.3 × 35.5 × 35 mm</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Varian Warna</span>
                <span class="font-black text-slate-800">Black &amp; White</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Berat Paket</span>
                <span class="font-black text-slate-800">750g (Set Bundle)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Dikirim Dari</span>
                <span class="font-black text-slate-800">Kab. Tangerang</span>
            </div>
        </div>
    </div>
</div>',
            'specs' => [
                'Kategori' => 'Fotografi / Kamera / Kamera Action',
                'Judul' => 'Osmo Pocket 3 DJ02 Pocket Gimbal Camera 4K HD 360° Rotating Lens Vlog Action Cam',
                'Keterangan Judul' => 'Kamera Vlog Gimbal Saku DJ02 4K HD dengan Lensa Putar 360°, Layar Putar 2.0 Inci, Built-in Flash, Baterai 2000 mAh, Support MicroSD 128GB & Paket Mini Tripod Combo',
                'Harga' => 'Rp 732.493',
                'harga' => '732.493',
                'Beli Langsung' => 'https://s.shopee.co.id/AKcf9qYRYS',
                'beli langsung' => 'https://s.shopee.co.id/AKcf9qYRYS',
                'tags' => 'gadgets, semuaproduk, katalogteknologi',
            ],
        ],
        [
            'id' => 10,
            'slug' => 'post-10',
            'aliases' => ['10', 'post-10', 'post10', 'produk-10', 'bantal-pijat-leher-elektrik', 'bantal-pijat-travel-o', 'bantal-pijat-memory-foam'],
            'title' => 'Bantal Pijat Leher Elektrik Travel-O Pemanas Memory Foam Rechargeable',
            'display_title' => 'Bantal Pijat Leher Elektrik Travel-O',
            'subtitle' => 'Bantal Pijat Leher Portable Travel-O dengan 3 Mode Pijat Rotasi 360°, Fungsi Pemanas Relaksasi, Busa Memory Foam Ergonomis & Baterai Rechargeable hingga 2000 mAh',
            'category_name' => 'Gadgets & Wearables',
            'category_slug' => 'gadgetswearables',
            'category_url' => 'https://toyspixels.com/gadgetswearables',
            'age' => 'Travel & Relaksasi',
            'type' => 'Electric Neck Massager',
            'age_type' => 'Travel & Relaksasi/Electric Neck Massager',
            'price' => '450.200',
            'raw_price' => 450200,
            'original_price' => '',
            'discount_badge' => 'BEBAS PENGEMBALIAN | RECHARGEABLE',
            'rating' => '4.7',
            'sold' => '47 Terjual',
            'reviews_count' => '13',
            'warranty' => 'Bebas Pengembalian & Lisensi K3L Resmi',
            'image' => 'images/toys/post-10/1.webp',
            'thumbnail' => 'images/toys/post-10/1.webp',
            'gallery' => [
                'images/toys/post-10/1.webp',
                'images/toys/post-10/2.webp',
                'images/toys/post-10/3.webp',
                'images/toys/post-10/4.webp',
                'images/toys/post-10/5.webp',
                'images/toys/post-10/6.webp',
                'images/toys/post-10/7.webp',
                'images/toys/post-10/8.webp',
                'images/toys/post-10/9.webp',
            ],
            'affiliate_url' => 'https://s.shopee.co.id/8fURC6FqTD',
            'shopee_url' => 'https://s.shopee.co.id/8fURC6FqTD',
            'tokopedia_url' => 'https://tokopedia.com',
            'tag' => 'produkteknologi',
            'tags' => [
                'gadgets',
                'gadgetswearables',
                'gadget',
                'semuaproduk',
                'katalogteknologi',
                'technology',
                'teknologi',
                'produkteknologi',
                'semua',
            ],
            'post_date' => '2026-12-04',
            'summary' => 'Bantal pijat leher elektrik Travel-O portabel dengan 3 pilihan mode pijat rotasi 360° dan fitur pemanas untuk meredakan pegal serta kaku di perjalanan maupun kantor. Menggunakan busa Memory Foam tebal ergonomis yang lembut dan tidak mudah kempis, baterai rechargeable 1200–2000 mAh via Micro USB, serta bersertifikat resmi K3L & MKG.',
            'content' => '<div class="space-y-6 text-slate-700 leading-relaxed">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 not-prose my-4">
        <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200">
            <h4 class="font-black text-[#1677d2] text-sm flex items-center gap-2 mb-1.5">
                <span>💆</span> 3 Mode Pijat Rotasi 360° &amp; Pemanas
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Menghadirkan pijatan 3D dua arah (knead, pinch, catch) dengan 3 tingkat intensitas dari lembut hingga kuat serta fungsi pemanas untuk meredakan otot leher tegang dan kaku.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200">
            <h4 class="font-black text-amber-700 text-sm flex items-center gap-2 mb-1.5">
                <span>☁️</span> Memory Foam Tebal &amp; Empuk
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Lapisan kain 95% Polyester + 5% Spandex berpadu dengan Memory Foam tebal yang mengikuti kontur leher secara otomatis dan kembali ke bentuk semula tanpa mudah kempis.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200">
            <h4 class="font-black text-emerald-700 text-sm flex items-center gap-2 mb-1.5">
                <span>🔋</span> Baterai Rechargeable hingga 2000 mAh
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Bebas kabel saat dipakai berkat baterai isi ulang kapasitas 2000 mAh (varian Brown) dan 1200 mAh (varian Gray &amp; Pink) dengan pengisian praktis lewat port Micro USB DC 5V.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-purple-50/70 border border-purple-200">
            <h4 class="font-black text-purple-700 text-sm flex items-center gap-2 mb-1.5">
                <span>✈️</span> Desain Ergonomis 360° Travel-Ready
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Dilengkapi penyangga penuh 360° dengan tali pengunci yang dapat diatur serta bobot ringan 462 gram, ideal digunakan di mobil, pesawat, kereta, maupun saat istirahat di kantor.
            </p>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-black text-[#0B1A30] mb-3 flex items-center gap-2">
            <span>📦</span> Kelengkapan Paket &amp; Informasi Varian
        </h3>
        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-700 space-y-2">
            <div class="flex items-start gap-2">
                <span class="text-emerald-600 font-bold">✓</span>
                <span><strong>Isi Dalam Box:</strong> 1x Bantal Pijat Leher Elektrik Travel-O, 1x Kabel Micro USB (panjang sekitar 50 cm), dan 1x Panduan Penggunaan.</span>
            </div>
            <div class="flex items-start gap-2">
                <span class="text-emerald-600 font-bold">✓</span>
                <span><strong>Pilihan Warna &amp; Kapasitas Baterai:</strong> Varian <strong>Coklat (Brown)</strong> dibekali baterai 2000 mAh, sedangkan varian <strong>Gray</strong> dan <strong>Pink</strong> dibekali baterai 1200 mAh.</span>
            </div>
            <div class="flex items-start gap-2">
                <span class="text-emerald-600 font-bold">✓</span>
                <span><strong>Terdaftar Resmi &amp; Aman:</strong> Dilengkapi lisensi resmi No. K3L: 25-L-007665 dan No. MKG: IMKG.1189.05.2026 dengan durasi sesi pijat otomatis sekitar 15 menit.</span>
            </div>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-black text-[#0B1A30] mb-3 flex items-center gap-2">
            <span>⚙️</span> Spesifikasi Teknis Produk
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs font-mono">
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Model</span>
                <span class="font-black text-slate-800">Travel-O U-Shaped Massager</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Mode Pijat</span>
                <span class="font-black text-emerald-600">3 Mode + Fungsi Pemanas</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Material</span>
                <span class="font-black text-slate-800">95% Polyester, 5% Spandex, Memory Foam</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Kapasitas Baterai</span>
                <span class="font-black text-emerald-600">2000 mAh (Brown) / 1200 mAh</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Konsumsi Daya</span>
                <span class="font-black text-slate-800">3.7 W (Input DC 5V)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Port Pengisian</span>
                <span class="font-black text-slate-800">Micro USB (Kabel ±50 cm)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Durasi Sesi Pijat</span>
                <span class="font-black text-slate-800">± 15 Menit per Sesi</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Dimensi Bantal</span>
                <span class="font-black text-slate-800">250 x 230 x 110 mm</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Berat Bersih</span>
                <span class="font-black text-slate-800">462 gram</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Varian Warna</span>
                <span class="font-black text-slate-800">Gray, Coklat, Pink</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Lisensi Resmi</span>
                <span class="font-black text-emerald-600">K3L 25-L-007665 / MKG</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Dikirim Dari</span>
                <span class="font-black text-slate-800">Kota Jakarta Barat</span>
            </div>
        </div>
    </div>
</div>',
            'specs' => [
                'Kategori' => 'Kesehatan / Alat Kesehatan / Alat Pijat & Terapi',
                'Judul' => 'Bantal Pijat Leher Elektrik Travel-O Pemanas Memory Foam Rechargeable',
                'Keterangan Judul' => 'Bantal Pijat Leher Portable Travel-O dengan 3 Mode Pijat Rotasi 360°, Fungsi Pemanas Relaksasi, Busa Memory Foam Ergonomis & Baterai Rechargeable hingga 2000 mAh',
                'Harga' => 'Rp 450.200',
                'harga' => '450.200',
                'Beli Langsung' => 'https://s.shopee.co.id/8fURC6FqTD',
                'beli langsung' => 'https://s.shopee.co.id/8fURC6FqTD',
                'tags' => 'gadgets, semuaproduk, katalogteknologi',
            ],
        ],
        [
            'id' => 11,
            'slug' => 'post-11',
            'aliases' => ['11', 'post-11', 'post11', 'produk-11', 'goojodoq-5000mah-mini-powerbank', 'goojodoq-mini-powerbank', 'mini-powerbank-lightning-type-c'],
            'title' => 'GOOJODOQ 5000mAh Mini Powerbank Colokan Ganda Lightning + Type-C Built-in Cable',
            'display_title' => 'GOOJODOQ 5000mAh Mini Powerbank',
            'subtitle' => 'Powerbank Mini Kapsul GOOJODOQ 5000mAh–10000mAh Colokan Lipat Ganda Lightning & Type-C untuk iPhone & Android, Layar LED Digital, Hidden Phone Stand, Tali Lanyard Kabel USB-A & Ringan 100g',
            'category_name' => 'Mobile & Tablets',
            'category_slug' => 'mobiletablets',
            'category_url' => 'https://toyspixels.com/mobiletablets',
            'age' => 'Mobile & Travel',
            'type' => 'Mini Powerbank 5000mAh',
            'age_type' => 'Mobile & Travel/Mini Powerbank 5000mAh',
            'price' => '109.000 - Rp 129.000',
            'raw_price' => 109000,
            'original_price' => 'Rp 109.000 - Rp 160.000',
            'discount_badge' => 'DISKON 19% | 100% ORIGINAL',
            'rating' => '4.8',
            'sold' => '10RB+ Terjual',
            'reviews_count' => '4,5RB',
            'warranty' => '15 Hari Pengembalian & Garansi 3 Bulan',
            'image' => 'images/toys/post-11/1.webp',
            'thumbnail' => 'images/toys/post-11/1.webp',
            'gallery' => [
                'images/toys/post-11/1.webp',
                'images/toys/post-11/2.webp',
                'images/toys/post-11/3.webp',
                'images/toys/post-11/4.webp',
                'images/toys/post-11/5.webp',
                'images/toys/post-11/6.webp',
                'images/toys/post-11/7.webp',
                'images/toys/post-11/8.webp',
                'images/toys/post-11/9.webp',
            ],
            'affiliate_url' => 'https://s.shopee.co.id/8KranvwnYP',
            'shopee_url' => 'https://s.shopee.co.id/8KranvwnYP',
            'tokopedia_url' => 'https://tokopedia.com',
            'tag' => 'produkteknologi',
            'tags' => [
                'mobiletablets',
                'mobile-tablets',
                'gadgets',
                'gadgetswearables',
                'gadget',
                'semuaproduk',
                'katalogteknologi',
                'technology',
                'teknologi',
                'produkteknologi',
                'semua',
            ],
            'post_date' => '2026-12-05',
            'summary' => 'Powerbank mini kapsul GOOJODOQ berukuran saku (72x42x27mm, berat hanya 100g) dengan colokan lipat ganda Lightning & Type-C yang kompatibel untuk iPhone maupun Android tanpa repot kabel tambahan. Dilengkapi layar LED persentase baterai digital, hidden stand penyangga HP, kabel USB-A internal multifungsi sebagai tali lanyard, 2 input pengisian daya, serta aman dibawa ke kabin pesawat.',
            'content' => '<div class="space-y-6 text-slate-700 leading-relaxed">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 not-prose my-4">
        <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200">
            <h4 class="font-black text-[#1677d2] text-sm flex items-center gap-2 mb-1.5">
                <span>🔌</span> Colokan Lipat Ganda Lightning &amp; Type-C
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Dirancang dengan 2 konektor lipat bawaan (Lightning untuk iPhone/iPad &amp; Type-C untuk Android/tablet), tinggal colok langsung ke port HP tanpa perlu membawa kabel terpisah.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-purple-50/70 border border-purple-200">
            <h4 class="font-black text-purple-700 text-sm flex items-center gap-2 mb-1.5">
                <span>📱</span> Hidden Stand &amp; Tali Lanyard TPU
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Dilengkapi penyangga tersembunyi untuk menonton video secara horizontal maupun vertikal sambil mengisi daya, serta kabel TPU lentur yang berfungsi sebagai tali gantungan praktis.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200">
            <h4 class="font-black text-emerald-700 text-sm flex items-center gap-2 mb-1.5">
                <span>🔢</span> Layar LED Digital &amp; 2 Input Fleksibel
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Menampilkan sisa daya secara presisi dalam angka persentase di layar LED, didukung 2 opsi pengisian ulang melalui kabel USB-A bawaan maupun port input USB Type-C.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200">
            <h4 class="font-black text-amber-700 text-sm flex items-center gap-2 mb-1.5">
                <span>✈️</span> Super Ringan 100g &amp; Aman Masuk Pesawat
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Ukuran mini seukuran lipstik (72 x 42 x 27 mm) dengan bobot hanya 100 gram, dilengkapi 6 sistem proteksi cerdas (anti overheat, korsleting, overcharge) yang memenuhi standar penerbangan.
            </p>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-black text-[#0B1A30] mb-3 flex items-center gap-2">
            <span>✨</span> Keunggulan &amp; Pilihan Varian GOOJODOQ Mini Powerbank
        </h3>
        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-700 space-y-2">
            <div class="flex items-start gap-2">
                <span class="text-emerald-600 font-bold">✓</span>
                <span><strong>Pilihan Kapasitas &amp; Warna Estetik:</strong> Tersedia versi <strong>5000mAh</strong> (AD4029 White, Black, Pink, Purple) serta opsi kapasitas lebih besar <strong>10000mAh</strong> (Pink, Black, White, Blue).</span>
            </div>
            <div class="flex items-start gap-2">
                <span class="text-emerald-600 font-bold">✓</span>
                <span><strong>6 Lapis Proteksi Keamanan:</strong> Dilengkapi perlindungan overcharging, over-temperature, short circuit, overvoltage, over-discharge, dan overcurrent untuk keamanan baterai smartphone Anda.</span>
            </div>
            <div class="flex items-start gap-2">
                <span class="text-emerald-600 font-bold">✓</span>
                <span><strong>Terlaris &amp; Jaminan Original:</strong> Terjual lebih dari 10RB+ unit dengan 4,5RB penilaian bintang 4.8, jaminan 100% original, 15 hari pengembalian, dan garansi supplier 3 bulan.</span>
            </div>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-black text-[#0B1A30] mb-3 flex items-center gap-2">
            <span>⚙️</span> Spesifikasi Teknis Produk
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs font-mono">
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Merek &amp; Model</span>
                <span class="font-black text-slate-800">GOOJODOQ (AD4029)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Kapasitas Baterai</span>
                <span class="font-black text-emerald-600">5000mAh / 10000mAh</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Konektor Output</span>
                <span class="font-black text-slate-800">Lightning + Type-C (Lipat)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Port Input</span>
                <span class="font-black text-slate-800">Kabel USB-A + Port Type-C</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Indikator Daya</span>
                <span class="font-black text-emerald-600">Layar LED Digital (%)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Fitur Tambahan</span>
                <span class="font-black text-slate-800">Hidden Stand + TPU Lanyard</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Dimensi Unit</span>
                <span class="font-black text-slate-800">72 x 42 x 27 mm (Saku)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Berat Produk</span>
                <span class="font-black text-slate-800">100 gram (Ultra Ringan)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Kompatibilitas</span>
                <span class="font-black text-slate-800">iPhone, iPad &amp; Android</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Standar Kabin</span>
                <span class="font-black text-emerald-600">Airline Friendly (Safe)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Masa Garansi</span>
                <span class="font-black text-slate-800">3 Bulan (Garansi Supplier)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Dikirim Dari</span>
                <span class="font-black text-slate-800">Kota Surabaya</span>
            </div>
        </div>
    </div>
</div>',
            'specs' => [
                'Kategori' => 'Handphone & Aksesoris / Powerbank & Baterai / Powerbank',
                'Judul' => 'GOOJODOQ 5000mAh Mini Powerbank Colokan Ganda Lightning + Type-C Built-in Cable',
                'Keterangan Judul' => 'Powerbank Mini Kapsul GOOJODOQ 5000mAh–10000mAh Colokan Lipat Ganda Lightning & Type-C untuk iPhone & Android, Layar LED Digital, Hidden Phone Stand, Tali Lanyard Kabel USB-A & Ringan 100g',
                'Harga' => 'Rp 109.000 - Rp 129.000',
                'harga' => '109.000 - Rp 129.000',
                'Beli Langsung' => 'https://s.shopee.co.id/8KranvwnYP',
                'beli langsung' => 'https://s.shopee.co.id/8KranvwnYP',
                'tags' => 'mobiletablets, gadgets, semuaproduk, katalogteknologi',
            ],
        ],
        [
            'id' => 12,
            'slug' => 'post-12',
            'aliases' => ['12', 'post-12', 'post12', 'produk-12', 'goojodoq-gfs007-mini-turbo-fan', 'goojodoq-gfs007', 'kipas-angin-mini-turbo-goojodoq'],
            'title' => 'GOOJODOQ GFS007 Mini Turbo Kipas Angin High Speed 20000RPM 100 Level',
            'display_title' => 'GOOJODOQ GFS007 Mini Turbo Fan',
            'subtitle' => 'Kipas Angin Genggam Mini Turbo GOOJODOQ GFS007 Motor Brushless 20.000 RPM Angin 9m/s, 100 Level Kecepatan, Layar LED Digital, Baterai 4000mAh Type-C & Tali Lanyard Outdoor',
            'category_name' => 'Gadgets & Wearables',
            'category_slug' => 'gadgetswearables',
            'category_url' => 'https://toyspixels.com/gadgetswearables',
            'age' => 'Outdoor & Travel',
            'type' => 'Mini Turbo Fan 20000RPM',
            'age_type' => 'Outdoor & Travel/Mini Turbo Fan 20000RPM',
            'price' => '78.900 - Rp 259.000',
            'raw_price' => 78900,
            'original_price' => 'Rp 78.900 - Rp 550.000',
            'discount_badge' => 'DISKON 60% | 100% ORIGINAL',
            'rating' => '4.9',
            'sold' => '10RB+ Terjual',
            'reviews_count' => '3,8RB',
            'warranty' => '15 Hari Pengembalian & Garansi 3 Bulan',
            'image' => 'images/toys/post-12/1.webp',
            'thumbnail' => 'images/toys/post-12/1.webp',
            'gallery' => [
                'images/toys/post-12/1.webp',
                'images/toys/post-12/2.webp',
                'images/toys/post-12/3.webp',
                'images/toys/post-12/4.webp',
                'images/toys/post-12/5.webp',
                'images/toys/post-12/6.webp',
                'images/toys/post-12/7.webp',
                'images/toys/post-12/8.webp',
                'images/toys/post-12/9.webp',
            ],
            'affiliate_url' => 'https://s.shopee.co.id/2gDE4oLBTR',
            'shopee_url' => 'https://s.shopee.co.id/2gDE4oLBTR',
            'tokopedia_url' => 'https://tokopedia.com',
            'tag' => 'produkteknologi',
            'tags' => [
                'gadgets',
                'gadgetswearables',
                'gadget',
                'semuaproduk',
                'katalogteknologi',
                'technology',
                'teknologi',
                'produkteknologi',
                'semua',
            ],
            'post_date' => '2026-12-06',
            'summary' => 'Kipas angin mini turbo genggam & desktop GOOJODOQ GFS007 dengan motor brushless berkecepatan 20.000 RPM dan 5 bilah turbofan yang menghasilkan hembusan angin hingga 9m/s (10x lebih kuat). Dilengkapi pengaturan kecepatan 100 level presisi, layar LED digital penunjuk kecepatan & baterai, baterai 4000mAh tahan 2–12 jam dengan port Type-C, bodi ringkas 151g, serta tali lanyard praktis untuk aktivitas luar ruangan.',
            'content' => '<div class="space-y-6 text-slate-700 leading-relaxed">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 not-prose my-4">
        <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-200">
            <h4 class="font-black text-[#1677d2] text-sm flex items-center gap-2 mb-1.5">
                <span>💨</span> Motor Brushless 20.000 RPM &amp; Angin 9m/s
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Memadukan 5 bilah turbofan bersudut kemiringan tinggi dan motor brushless 20.000 RPM untuk hembusan udara terkonsentrasi hingga 9m/s — 10x lebih bertenaga dari kipas genggam biasa.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-purple-50/70 border border-purple-200">
            <h4 class="font-black text-purple-700 text-sm flex items-center gap-2 mb-1.5">
                <span>🎚️</span> 100 Level Pengaturan Kecepatan Presisi
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Sesuaikan embusan dari angin sepoi-sepoi hingga turbo kencang! Tekan singkat tombol +/- untuk melompat 20 level, atau tekan lama untuk penyesuaian stepless halus dari level 1 hingga 100.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200">
            <h4 class="font-black text-emerald-700 text-sm flex items-center gap-2 mb-1.5">
                <span>🔋</span> Baterai 4000mAh Tahan 2–12 Jam
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Pengisian penuh sekitar 2,5 jam melalui port USB Type-C universal (bisa dari powerbank, charger mobil, atau laptop) untuk pemakaian nonstop hingga 12 jam tergantung level kecepatan.
            </p>
        </div>
        <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200">
            <h4 class="font-black text-amber-700 text-sm flex items-center gap-2 mb-1.5">
                <span>📟</span> Layar LED Digital &amp; Desain Saku 151g
            </h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Layar LED menampilkan level kecepatan dan sisa baterai secara real-time. Ukurannya lebih kecil dari ponsel (125 x 61 x 36 mm, berat 151g) lengkap dengan tali lanyard gantung leher.
            </p>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-black text-[#0B1A30] mb-3 flex items-center gap-2">
            <span>✨</span> Keunggulan &amp; Pilihan Varian GOOJODOQ GFS007
        </h3>
        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-slate-700 space-y-2">
            <div class="flex items-start gap-2">
                <span class="text-emerald-600 font-bold">✓</span>
                <span><strong>Pilihan Warna Stylish &amp; Paket Bundling:</strong> Tersedia warna Black, Pink, Purple, White, Urban Silver (GFS007), varian baterai 4000mAh, serta paket bundling kombo 2 unit lebih hemat.</span>
            </div>
            <div class="flex items-start gap-2">
                <span class="text-emerald-600 font-bold">✓</span>
                <span><strong>Siap Genggam &amp; Desktop:</strong> Nyaman digenggam lama tanpa pegal, bisa diletakkan di meja kerja/belajar, atau digantung di leher saat jogging, konser, dan traveling outdoor.</span>
            </div>
            <div class="flex items-start gap-2">
                <span class="text-emerald-600 font-bold">✓</span>
                <span><strong>Best Seller &amp; Terjamin:</strong> Terjual 10RB+ unit dengan 3,8RB penilaian bintang 4.9, jaminan 100% original, COD-Cek Dulu, 15 hari pengembalian, serta bersertifikat SIRIM.</span>
            </div>
        </div>
    </div>

    <div>
        <h3 class="text-lg font-black text-[#0B1A30] mb-3 flex items-center gap-2">
            <span>⚙️</span> Spesifikasi Teknis Produk
        </h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs font-mono">
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Merek &amp; Model</span>
                <span class="font-black text-slate-800">GOOJODOQ GFS007</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Motor &amp; Kecepatan</span>
                <span class="font-black text-emerald-600">Brushless 20.000 RPM</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Kecepatan Angin</span>
                <span class="font-black text-slate-800">Maksimal hingga 9 m/s</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Level Kecepatan</span>
                <span class="font-black text-emerald-600">100 Level (Stepless)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Bilah Kipas</span>
                <span class="font-black text-slate-800">5 Bilah Turbofan</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Kapasitas Baterai</span>
                <span class="font-black text-slate-800">4000 mAh (2–12 Jam)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Pengisian Daya</span>
                <span class="font-black text-slate-800">USB Type-C (± 2,5 Jam)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Layar &amp; Aksesori</span>
                <span class="font-black text-slate-800">LED Digital + Lanyard</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Dimensi &amp; Berat</span>
                <span class="font-black text-slate-800">125 x 61 x 36 mm (151g)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Sertifikasi</span>
                <span class="font-black text-emerald-600">SIRIM Certified (Yes)</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Masa Garansi</span>
                <span class="font-black text-slate-800">3 Bulan</span>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                <span class="text-slate-400 block text-[10px] uppercase font-bold">Dikirim Dari</span>
                <span class="font-black text-slate-800">Kota Surabaya</span>
            </div>
        </div>
    </div>
</div>',
            'specs' => [
                'Kategori' => 'Handphone & Aksesoris / Handphone & Tablet Aksesoris / Kipas USB',
                'Judul' => 'GOOJODOQ GFS007 Mini Turbo Kipas Angin High Speed 20000RPM 100 Level',
                'Keterangan Judul' => 'Kipas Angin Genggam Mini Turbo GOOJODOQ GFS007 Motor Brushless 20.000 RPM Angin 9m/s, 100 Level Kecepatan, Layar LED Digital, Baterai 4000mAh Type-C & Tali Lanyard Outdoor',
                'Harga' => 'Rp 78.900 - Rp 259.000',
                'harga' => '78.900 - Rp 259.000',
                'Beli Langsung' => 'https://s.shopee.co.id/2gDE4oLBTR',
                'beli langsung' => 'https://s.shopee.co.id/2gDE4oLBTR',
                'tags' => 'gadgets, semuaproduk, katalogteknologi',
            ],
        ],
    ];

    /**
     * Dapatkan semua data post artikel resmi.
     */
    public static function all(): Collection
    {
        return collect(self::$posts)->sortByDesc(function ($item) {
            return $item['post_date'] ?? '2026-11-01';
        })->values();
    }

    /**
     * Cari post berdasarkan slug atau alias (contoh: post-1, 1, post1).
     */
    public static function findBySlug(string $slug): ?array
    {
        $normalized = strtolower(trim($slug));

        foreach (self::$posts as $post) {
            if ($post['slug'] === $normalized) {
                return $post;
            }
            if (isset($post['aliases']) && in_array($normalized, $post['aliases'])) {
                return $post;
            }
            if ((string) $post['id'] === $normalized) {
                return $post;
            }
        }

        return null;
    }

    /**
     * Cari post berdasarkan ID numerik.
     */
    public static function findById(int|string $id): ?array
    {
        $targetId = (int) $id;
        foreach (self::$posts as $post) {
            if ((int) $post['id'] === $targetId) {
                return $post;
            }
        }

        return null;
    }

    /**
     * Filter post berdasarkan tag tertentu.
     */
    public static function filterByTag(string $tag): Collection
    {
        $normalized = strtolower(trim($tag));
        if ($normalized === 'all') {
            return self::all();
        }

        return self::all()->filter(function ($item) use ($normalized) {
            return in_array($normalized, $item['tags'] ?? []) || ($item['tag'] ?? null) === $normalized;
        })->values();
    }
}
