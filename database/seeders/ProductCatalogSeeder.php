<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $items = array (
  0 => 
  array (
    'id' => 430,
    'name' => 'Event Set Promosi',
    'subtitle' => 'Paket suvenir event promosi praktis dengan tas spunbond, lanyard id card, pulpen, dan pin bros',
    'description' => 'Paket suvenir promosi praktis dan ekonomis untuk dibagikan kepada pengunjung booth pameran, event kantor, konser, festival, dan roadshow perusahaan.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Tas Spunbond 30x40 cm',
      1 => 'Tali Lanyard ID Card Sublimasi',
      2 => 'Pulpen Promosi KHI 501',
      3 => 'Pin Button Bros Ukuran 44 mm',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Paket Event & Pameran',
      'Minimum Order' => '50 Paket',
      'Pilihan Cetak Logo' => 'Sablon & Digital Full Color',
      'Waktu Pengerjaan' => '3 - 5 Hari Kerja',
    ),
  ),
  1 => 
  array (
    'id' => 431,
    'name' => 'Exhibition Set Pameran',
    'subtitle' => 'Paket merchandise pameran eksklusif dengan totebag kanvas, tumbler sport, dan buku memo',
    'description' => 'Paket cinderamata pameran dan booth expo yang dirancang untuk menarik perhatian pengunjung profesional dan calon klien potensial.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Totebag Kanvas Tebal 30x40 cm',
      1 => 'Tumbler Sport 500 ml',
      2 => 'Buku Catatan Memo A5',
      3 => 'Pulpen Metal Promosi',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Paket Pameran & Expo',
      'Minimum Order' => '50 Paket',
      'Pilihan Cetak Logo' => 'Sablon, Laser Engraving, Digital UV',
      'Waktu Pengerjaan' => '5 - 7 Hari Kerja',
    ),
  ),
  2 => 
  array (
    'id' => 1014,
    'name' => 'Custom Package Merchandise',
    'subtitle' => 'Paket custom merchandise promosi sesuai kebutuhan dan anggaran spesifik perusahaan',
    'description' => 'Paket fleksibel yang memungkinkan klien mengombinasikan beragam produk suvenir promosi pilihan dengan kemasan eksklusif.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Produk Custom Pilihan Klien',
      1 => 'Kemasan Hardbox / Goodiebag Custom Logo',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Custom Merchandise',
      'Minimum Order' => '50 Paket',
      'Waktu Pengerjaan' => 'Fleksibel 5 - 10 Hari',
    ),
  ),
  3 => 
  array (
    'id' => 1080,
    'name' => 'Client Appreciation Gift Set 2',
    'subtitle' => 'Set suvenir apresiasi klien eksekutif dengan smart tumbler LED, agenda binder, dan pulpen grafir',
    'description' => 'Paket cinderamata eksklusif untuk mempererat hubungan bisnis dengan mitra kerja dan klien prioritas dalam kemasan hardbox magnetik mewah.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Smart Tumbler LED Suhu 500 ml',
      1 => 'Buku Agenda Kulit PU A5 Pengunci Magnet',
      2 => 'Pulpen Metal Luxury Twist Action',
      3 => 'Hardbox Magnetik Eksklusif Berbusa',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Client Appreciation Gift Set',
      'Kemasan' => 'Hardbox Magnetik Premium',
      'Minimum Order' => '50 Paket',
      'Pilihan Cetak Logo' => 'Laser Engraving & Hotprint Foil Emas/Silver',
    ),
  ),
  4 => 
  array (
    'id' => 1081,
    'name' => 'Client Set Premium',
    'subtitle' => 'Set hadiah korporat elegan untuk apresiasi loyalitas klien dan rekanan bisnis strategis',
    'description' => 'Hadiah cinderamata berkelas yang memadukan keindahan desain dan fungsi harian kantor, dikemas dalam hardbox custom bermolding presisi.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Tumbler Vacuum Flask Stainless 500 ml',
      1 => 'Buku Agenda Kulit A5',
      2 => 'Pulpen Metal Eksekutif',
      3 => 'Kotak Kartu Nama Stainless Kulit',
      4 => 'Hardbox Eksklusif',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Client Set Premium',
      'Minimum Order' => '50 Paket',
      'Pilihan Cetak Logo' => 'Laser Engraving, Deboss Kulit, Sablon Box',
      'Waktu Pengerjaan' => '7 - 10 Hari Kerja',
    ),
  ),
  5 => 
  array (
    'id' => 1082,
    'name' => 'Corporate Gift Set Deluxe 2',
    'subtitle' => 'Paket hadiah korporat mewah dengan powerbank Arden 10.000 mAh dan tumbler double-wall',
    'description' => 'Paket corporate gift pilihan favorit untuk cinderamata rapat umum pemegang saham (RUPS), peresmian gedung baru, dan suvenir pimpinan instansi.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Powerbank Arden 10.000 mAh Real Capacity',
      1 => 'Tumbler Vacuum Flask Stainless 304 500 ml',
      2 => 'Pulpen Metal Luxury',
      3 => 'Hardbox Eksklusif Magnetik',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Corporate Gift Set',
      'Garansi Powerbank' => '18 Bulan',
      'Minimum Order' => '50 Paket',
      'Pilihan Cetak Logo' => 'Laser Engraving & Digital UV Print',
    ),
  ),
  6 => 
  array (
    'id' => 1083,
    'name' => 'Corporate Gift Set Utama',
    'subtitle' => 'Paket suvenir kantor serbaguna kombinasi tumbler stainless, agenda kerja, dan alat tulis eksekutif',
    'description' => 'Kombinasi suvenir korporat serbaguna yang dirancang untuk mendukung produktivitas kerja harian dengan tampilan identitas brand perusahaan yang berwibawa.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Tumbler Stainless Steel 500 ml',
      1 => 'Buku Agenda Kerja PU Leather A5',
      2 => 'Pulpen Metal Luxury Twist',
      3 => 'Hardbox Premium + Pita Satin',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Corporate Gift Set',
      'Minimum Order' => '50 Paket',
      'Pilihan Cetak Logo' => 'Laser Engraving & Hotprint Foil Emas',
      'Waktu Pengerjaan' => '5 - 7 Hari Kerja',
    ),
  ),
  7 => 
  array (
    'id' => 1084,
    'name' => 'Gift Set - Deluxe Aura',
    'subtitle' => 'Paket gift set korporat eksklusif kombinasi tumbler stainless, agenda kulit, dan pulpen metal luxury',
    'description' => 'Set cinderamata mewah berdesain monokrom elegan yang dikemas dalam kotak hardbox berbusa presisi. Pilihan nomor satu untuk hadiah onboarding karyawan baru, suvenir direksi, dan apresiasi rekanan bisnis.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Tumbler Stainless Steel Vacuum Flask 500 ml',
      1 => 'Buku Agenda Cover PU Leather A5 Pengunci Magnet',
      2 => 'Pulpen Metal Twist Action Luxury Custom Grafir',
      3 => 'Kotak Hardbox Magnetik Eksklusif + Busa Eva Spons Presisi',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Corporate Gift Set (Deluxe Series)',
      'Packaging' => 'Hardbox Premium Magnetik + Busa Eva Spons Khusus',
      'Drinkware' => 'Tumbler Vacuum Flask Stainless 500 ml (Tahan Panas/Dingin 8-12 Jam)',
      'Stationery' => 'Agenda Kulit PU A5 + Pulpen Logam Twist Action',
      'Pilihan Cetak Logo' => 'Laser Engraving pada Tumbler & Pulpen, Deboss/Foil pada Agenda & Box',
      'Garansi' => '30 Hari',
    ),
  ),
  8 => 
  array (
    'id' => 1085,
    'name' => 'Gift Set - Deluxe Glow',
    'subtitle' => 'Paket gift set cerdas dengan smart tumbler LED suhu, agenda eksekutif, dan flashdisk metal',
    'description' => 'Gift set berteknologi modern yang menghadirkan smart tumbler dengan sensor temperatur LED digital pada tutupnya, dipadukan buku agenda kulit dan flashdisk metal putar dalam kemasan box mewah berpita.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Smart Tumbler LED Temperature Vacuum Flask 500 ml',
      1 => 'Buku Agenda Kulit Eksekutif A5 Pengunci Magnet',
      2 => 'Flashdisk Metal Swivel OTG 16GB (Garansi Lifetime)',
      3 => 'Pulpen Metal Rollerball Eksekutif',
      4 => 'Hardbox Mewah Eksklusif + Busa Molding Produk',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Corporate Gift Set (Deluxe Series)',
      'Packaging' => 'Hardbox Mewah Eksklusif + Busa Spons Cetak',
      'Smart Device' => 'Smart Tumbler LED Suhu 500 ml (Double Wall 304#SUS)',
      'Storage & Tulis' => 'Flashdisk Metal 16GB Lifetime Warranty + Pulpen Metal',
      'Agenda' => 'Buku Agenda Kulit PU A5 (100 Lembar Bergaris)',
      'Pilihan Cetak Logo' => 'Laser Engraving Grafir Logam & Hotprint Foil Emas/Silver',
      'Garansi' => 'Garansi Flashdisk Seumur Hidup & Tumbler 30 Hari',
    ),
  ),
  9 => 
  array (
    'id' => 1086,
    'name' => 'Gift Set - Ethnic Echo',
    'subtitle' => 'Paket gift set etnik kearifan lokal berpadu modern dengan aksen batik tulis dan kulit natural',
    'description' => 'Cinderamata bernuansa budaya Nusantara yang memadukan keindahan kain batik tradisional dengan fungsionalitas modern. Sangat diminati untuk tamu kehormatan kenegaraan, delegasi asing, dan cinderamata instansi pemerintah.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Buku Agenda Custom Aksen Batik & Kulit PU A5',
      1 => 'Gantungan Kunci Kulit Sapi Asli (Key Wallet)',
      2 => 'Pulpen Metal Eksklusif Motif Grafir Etnik',
      3 => 'Hardbox Cinderamata dengan Sablon Motif Batik Tradisional',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Corporate Gift Set (Ethnic Culture Series)',
      'Packaging' => 'Hardbox Eksklusif Lapis Kain / Motif Etnik Batik',
      'Buku Agenda' => 'Agenda A5 Kombinasi Kain Batik Asli & PU Leather',
      'Aksesoris Kulit' => 'Key Wallet Dompet Kunci Lipat Kulit Sapi',
      'Alat Tulis' => 'Pulpen Metal Twist Grafir Logo/Nama',
      'Pilihan Cetak Logo' => 'Deboss Panas, Laser Engraving, Hotprint Foil Emas',
      'Garansi' => '30 Hari',
    ),
  ),
  10 => 
  array (
    'id' => 1087,
    'name' => 'Gift Set - Ethnic Rhythms',
    'subtitle' => 'Paket gift set ramah lingkungan tema natural bambu dan kayu alami dengan nuansa hangat',
    'description' => 'Paket hadiah korporat berkonsep Eco-Luxury yang menggunakan sentuhan material bambu dan kayu alami yang ramah lingkungan, dipadukan keindahan estetika minimalis.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Tumbler Termos Bodi Bambu Alami (Double Wall 304#SUS 500 ml)',
      1 => 'Buku Catatan Notebook Sampul Aksen Kayu Alami A5',
      2 => 'Pulpen Kayu Eksklusif + Kotak Tempat Pensil Kayu',
      3 => 'Flashdisk Kayu Natural Swivel 16GB',
      4 => 'Hardbox Natural Kraft Ramah Lingkungan',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Corporate Gift Set (Eco-Friendly & Wood Series)',
      'Packaging' => 'Hardbox Natural Kraft Premium + Tali Goni Cantik',
      'Drinkware' => 'Tumbler Bambu 500 ml Inner Stainless 304 Food Grade',
      'Alat Tulis' => 'Pulpen Kayu Solid + Kotak Kayu + Notebook Kayu A5',
      'Storage' => 'Flashdisk Kayu Alami 16GB Real Capacity',
      'Pilihan Cetak Logo' => 'Laser Grafir Kayu (Hasil Halus & Bernuansa Klasik)',
      'Garansi' => 'Garansi Flashdisk Seumur Hidup & Tumbler 30 Hari',
    ),
  ),
  11 => 
  array (
    'id' => 1088,
    'name' => 'Gift Set - Optimum Pulse',
    'subtitle' => 'Paket gift set teknologi eksekutif dengan powerbank Arden 10.000 mAh dan flashdisk metal OTG',
    'description' => 'Set suvenir gadget premium untuk mendukung mobilitas tinggi para profesional bisnis. Mengusung Power Bank Arden kapasitas riil 10.000 mAh bersertifikasi aman dan flashdisk metal putar OTG.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Powerbank Arden Real Capacity 10.000 mAh (Garansi 18 Bulan)',
      1 => 'Flashdisk Metal Swivel OTG 16GB (Garansi Lifetime)',
      2 => 'Pulpen Metal Eksekutif Twist Action',
      3 => 'Kabel Charger Fast Charging 3-in-1',
      4 => 'Hardbox Premium Magnetik dengan Busa Presisi',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Corporate Gift Set (Tech Gadget Series)',
      'Packaging' => 'Hardbox Hitam Matte Magnetik + Busa Molding',
      'Power Bank' => 'Arden 10.000 mAh Real Capacity (Dual Output & Multi Protection)',
      'Data Storage' => 'Flashdisk Metal OTG 16GB (USB & Micro USB / Type C)',
      'Aksesoris' => 'Kabel 3-in-1 Braided + Pulpen Metal Grafir',
      'Garansi Resmi' => 'Garansi Powerbank 18 Bulan & Flashdisk Seumur Hidup',
    ),
  ),
  12 => 
  array (
    'id' => 1089,
    'name' => 'Gift Set - Optimum Vibe',
    'subtitle' => 'Paket gift set audio & gadget dengan speaker bluetooth wireless portable dan aksesoris kantor',
    'description' => 'Paket suvenir modern yang menggabungkan speaker bluetooth portabel berbodi aluminium elegan dengan perlengkapan kantor premium dalam satu kemasan gift box istimewa.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Portable Bluetooth Speaker Wireless Bodi Aluminium',
      1 => 'Wireless Mouse Ergonomis 2.4 GHz',
      2 => 'Flashdisk Metal Swivel 16GB',
      3 => 'Pulpen Metal Pen Luxury',
      4 => 'Hardbox Eksklusif dengan Pegangan Jinjing',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Corporate Gift Set (Audio & Tech Series)',
      'Packaging' => 'Hardbox Jinjing Eksklusif + Busa Pelindung',
      'Audio' => 'Speaker Bluetooth Wireless (Baterai Tahan 2-3 Jam)',
      'Aksesoris Komputer' => 'Wireless Mouse 2.4 GHz + Flashdisk Metal 16GB',
      'Pilihan Cetak Logo' => 'Laser Engraving pada Bodi Logam, Digital UV Print',
      'Garansi' => 'Garansi Elektronik 1 Tahun & Flashdisk Seumur Hidup',
    ),
  ),
  13 => 
  array (
    'id' => 1090,
    'name' => 'Gift Set - Supreme Prestige',
    'subtitle' => 'Paket gift set VIP 5-in-1 terlengkap dengan tumbler vacuum flask, powerbank 10.000 mAh, dan agenda',
    'description' => 'Paket cinderamata kasta tertinggi yang dirancang untuk klien VIP, dewan komisaris, dan apresiasi pencapaian tahunan. Menghadirkan kombinasi tumbler vacuum flask stainless steel, powerbank Arden kapasitas besar, buku agenda kulit, dan pena eksklusif.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Tumbler Vacuum Flask Stainless Steel 304 500 ml',
      1 => 'Powerbank Arden Real Capacity 10.000 mAh Digital Display',
      2 => 'Buku Agenda Kulit PU A5 Ring Binder Lepas-Pasang',
      3 => 'Pulpen Metal Eksekutif Twist Action',
      4 => 'Name Card Holder Stainless Kulit',
      5 => 'Kotak Hardbox Jumbo Mewah + Pita Satin & Busa Bludru',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Corporate Gift Set (Supreme VIP Series)',
      'Packaging' => 'Hardbox Jumbo Tutup Magnetik + Busa Lapis Kain Bludru',
      'Drinkware' => 'Tumbler Vacuum Flask 500 ml (Tahan 12 Jam Panas/Dingin)',
      'Gadget' => 'Powerbank Arden 10.000 mAh LED Display (Garansi 18 Bulan)',
      'Stationery' => 'Agenda Leather Binder A5 + Pulpen Metal Grafir + Card Holder',
      'Pilihan Cetak Logo' => 'Laser Engraving Presisi, Hotprint Foil Emas pada Box & Agenda',
      'Garansi' => 'Garansi Resmi Powerbank 18 Bulan & Tumbler 30 Hari',
    ),
  ),
  14 => 
  array (
    'id' => 1091,
    'name' => 'Gift Set - Supreme Spectra',
    'subtitle' => 'Paket gift set super premium all-in-one dengan smart tumbler, powerbank, TWS earphone, dan agenda',
    'description' => 'Paket gift set terlengkap dan termewah dengan koleksi gadget pintar: Smart Tumbler LED suhu, Powerbank Arden 10.000 mAh, TWS Earphone nirkabel, serta agenda kulit premium dalam hardbox eksklusif.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Smart Tumbler LED Suhu 500 ml Double Wall 304#SUS',
      1 => 'Powerbank Arden Real Capacity 10.000 mAh Fast Charge',
      2 => 'TWS Bluetooth Earphone Nirkabel Model Hype',
      3 => 'Buku Agenda Kulit PU A5 Pengunci Magnetik',
      4 => 'Pulpen Metal Twist Action Luxury',
      5 => 'Hardbox VIP Mewah dengan Busa Beludru Spons Presisi',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Corporate Gift Set (Supreme Spectra All-in-One)',
      'Packaging' => 'Hardbox VIP Eksekutif + Spons Cetak Presisi Lapis Bludru',
      'Gadget Pintar' => 'Smart Tumbler LED Suhu 500ml + Powerbank 10.000mAh + TWS Earphone',
      'Stationery' => 'Agenda Kulit A5 + Pulpen Logam Mewah',
      'Pilihan Cetak Logo' => 'Laser Engraving Emas/Silver pada Seluruh Permukaan Logam',
      'Garansi' => 'Garansi Gadget 1 Tahun / 18 Bulan, Tumbler 30 Hari',
    ),
  ),
  15 => 
  array (
    'id' => 1092,
    'name' => 'Gathering Set Karyawan',
    'subtitle' => 'Paket seragam dan merchandise gathering lengkap dengan kaos katun, topi, dan botol minum',
    'description' => 'Paket perlengkapan acara Family Gathering, Employee Outing, dan Team Building kantor agar tim tampil kompak dan bersemangat.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Kaos Katun Combed 30s Custom Sablon',
      1 => 'Topi Baseball / Topi Rimba Bordir Komputer',
      2 => 'Botol Minum Sporty 600 ml',
      3 => 'Tas Serut Ransel Gymsack',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Paket Family Gathering & Outing',
      'Ukuran Kaos' => 'S, M, L, XL, XXL, 3XL',
      'Minimum Order' => '50 Paket',
      'Pilihan Cetak Logo' => 'Sablon Plastisol & Bordir Komputer',
    ),
  ),
  16 => 
  array (
    'id' => 1093,
    'name' => 'Anniversary Milestone Set',
    'subtitle' => 'Paket cinderamata peringatan hari jadi / ulang tahun perusahaan bernuansa eksklusif',
    'description' => 'Set suvenir peringatan HUT perusahaan (company anniversary) yang diperuntukkan bagi karyawan dan mitra atas kontribusi dan dedikasinya.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Plakat Akrilik / Kayu Grafir Penghargaan',
      1 => 'Tumbler Stainless Vacuum Flask 500 ml',
      2 => 'Payung Lipat 3 Lapis Silver Anti UV',
      3 => 'Hardbox Eksklusif Anniversary',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Anniversary & Milestone Gift Set',
      'Minimum Order' => '30 Paket',
      'Pilihan Cetak Logo' => 'Laser Cutting, Grafir Logam, Hotprint',
      'Waktu Pengerjaan' => '7 - 10 Hari Kerja',
    ),
  ),
  17 => 
  array (
    'id' => 1094,
    'name' => 'Holiday Hampers Classic',
    'subtitle' => 'Paket bingkisan hari raya Idul Fitri, Natal, dan Tahun Baru berdesain hangat dan elegan',
    'description' => 'Paket bingkisan hari raya untuk mempererat tali silaturahmi dengan kolega bisnis dan karyawan, lengkap dengan kartu ucapan kustom bertema hari raya.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Mug Keramik Custom Aksen Emas',
      1 => 'Termos Vacuum Flask 500 ml',
      2 => 'Toples Kue Kering Pilihan',
      3 => 'Kartu Ucapan Eksklusif + Box Hampers',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Holiday Hampers & Bingkisan Hari Raya',
      'Minimum Order' => '30 Paket',
      'Pilihan Cetak Logo' => 'Cetak Emas Sublimasi & Cetak Foil Box',
      'Waktu Pengerjaan' => '5 - 10 Hari Kerja',
    ),
  ),
  18 => 
  array (
    'id' => 1095,
    'name' => 'Holiday Hampers Premium Set',
    'subtitle' => 'Hampers hari raya eksekutif dengan tumbler stainless, mug premium, cookies, dan hardbox mewah',
    'description' => 'Bingkisan suvenir liburan dan hari raya kasta tertinggi dengan pilihan produk premium dalam kotak kado besar berornamen pita satin.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Tumbler Double Wall 304#SUS 500 ml',
      1 => 'Set 2 Cangkir Keramik Elegan',
      2 => 'Aneka Kue Kering / Cokelat Premium',
      3 => 'Hardbox Jumbo Tutup Magnetik + Pita',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Holiday Hampers Premium',
      'Minimum Order' => '30 Paket',
      'Pilihan Cetak Logo' => 'Laser Engraving Tumbler & Foil Emas Box',
      'Waktu Pengerjaan' => '7 - 10 Hari Kerja',
    ),
  ),
  19 => 
  array (
    'id' => 1096,
    'name' => 'Topi Baseball Caps Promosi',
    'subtitle' => 'Topi baseball 6 panel bahan drill & rafel tebal dengan pengatur klip besi dan bordir timbul',
    'description' => 'Topi baseball custom model 6 panel klasik dengan struktur visor depan kokoh yang melindungi dari sinar matahari. Dilengkapi pengatur ukuran belakang (gesper besi atau velcro) dan lubang ventilasi sirkulasi udara yang nyaman.',
    'product_type' => 'single',
    'dimensions' => 'All Size Dewasa (Adjustable)',
    'custom_method' => 'Bordir Komputer 3D Timbul, Sablon DTF',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#1E3A8A',
      2 => '#DC2626',
      3 => '#F3F4F6',
      4 => '#16A34A',
      5 => '#6B7280',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori' => 'Topi Baseball Custom (Baseball Caps)',
      'Pilihan Bahan' => 'Rafel Denim Tebal, Twill Katun, Drill, Double Mesh Jaring',
      'Struktur Topi' => 'Model 6 Panel dengan Lidah Visor Melengkung Kokoh',
      'Pengatur Ukuran Belakang' => 'Ring Gesper Besi Antik, Velcro Magic Tape, atau Klip Plastik Snapback',
      'Pilihan Warna' => 'Hitam, Navy, Merah, Putih, Hijau Army, Abu-abu',
      'Pilihan Bordir Logo' => 'Bordir Komputer 3D Timbul Rapat & Presisi',
      'Garansi' => '30 Hari',
    ),
  ),
  20 => 
  array (
    'id' => 1097,
    'name' => 'Topi Rimba Outdoor & Bucket Hat',
    'subtitle' => 'Topi rimba petualang dan bucket hat outdoor dilengkapi tali pengikat leher anti lepas',
    'description' => 'Topi rimba (boonie/bonnie hat) dan bucket hat outdoor dengan daun topi lebar 360 derajat untuk perlindungan maksimal dari panas dan hujan rintik. Dilengkapi tali dagu berkancing stopper yang pas untuk aktivitas hiking, outbound, survei lapangan, dan event komunitas.',
    'product_type' => 'single',
    'dimensions' => 'Diameter Lingkar Kepala 58 - 60 cm',
    'custom_method' => 'Bordir Komputer Presisi, Sablon DTF, Woven Patch',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#15803D',
      2 => '#78350F',
      3 => '#1E3A8A',
      4 => '#6B7280',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori' => 'Topi Rimba Outdoor & Bucket Hat (Boonie Hat)',
      'Pilihan Bahan' => 'Kain Ripstop Anti Robek, Drill Tebal, Kanvas Katun',
      'Fitur Unggulan' => 'Tali Dagu dengan Stopper Pengencang, Lubang Ventilasi Mata Ayam Logam',
      'Ukuran Lingkar Kepala' => 'All Size Dewasa (Diameter Lingkar ~58 - 60 cm)',
      'Pilihan Warna' => 'Hitam, Hijau Army, Cokelat Khaki, Navy, Loreng Camo',
      'Pilihan Cetak Logo' => 'Bordir Komputer Presisi, Sablon DTF, Woven Patch',
      'Garansi' => '30 Hari',
    ),
  ),
  21 => 
  array (
    'id' => 1098,
    'name' => 'Jaket & Outerwear Promosi Custom',
    'subtitle' => 'Jaket bomber, jaket windbreaker taslan, varsity, dan hoodie fleece hangat custom bordir',
    'description' => 'Jaket kustom beragam model untuk seragam komunitas, jaket touring, maupun merchandise corporate eksekutif. Menggunakan bahan kain pilihan tahan angin (windproof) dan air (water repellent) seperti Taslan dan Parasut, atau bahan lembut hangat seperti Fleece dan Baby Terry.',
    'product_type' => 'single',
    'dimensions' => 'Ukuran S, M, L, XL, XXL, 3XL',
    'custom_method' => 'Bordir Komputer, Sablon DTF, Leather Patch Deboss',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#1E3A8A',
      2 => '#6B7280',
      3 => '#78350F',
      4 => '#DC2626',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori' => 'Jaket & Outerwear Promosi Custom',
      'Pilihan Model' => 'Jaket Bomber, Windbreaker Parasut, Jaket Parka Lapangan, Hoodie Zipper, Jaket Denim Jeans',
      'Pilihan Bahan Luar' => 'Taslan Milky Water Repellent, Parasut Micro, Baby Terry, Cotton Fleece Tebal',
      'Pilihan Bahan Furing' => 'Furing Despo Halus, Jaring/Mesh Ventilasi, Polar Hangat',
      'Aksesoris' => 'Resleting YKK Metal/Vislon Awet, Rib Karet Manset Elastis, Tali Serut Hoodie',
      'Pilihan Aplikasi Logo' => 'Bordir Komputer High Density, Sablon DTF, Leather Patch',
      'Garansi' => '30 Hari',
    ),
  ),
  22 => 
  array (
    'id' => 1099,
    'name' => 'Dompet Kulit Custom & Key Wallet',
    'subtitle' => 'Dompet kunci lipat kulit sapi asli dan dompet kartu minimalis dengan grafir laser nama/logo',
    'description' => 'Dompet kulit eksklusif dan gantungan kunci lipat (key wallet) berbahan kulit sapi asli (genuine leather) atau PU leather premium. Jahitan tangan presisi dengan kancing jepit kokoh untuk menyimpan STNK, kunci kendaraan, dan uang darurat secara ringkas.',
    'product_type' => 'single',
    'dimensions' => '10 x 6 cm (Tertutup)',
    'custom_method' => 'Deboss Emboss Panas, Laser Engraving Grafir',
    'colors' => 
    array (
      0 => '#78350F',
      1 => '#111827',
      2 => '#D97706',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori' => 'Dompet Kulit Custom & Key Wallet (Gantungan Kunci Kulit)',
      'Pilihan Material' => 'Genuine Cow Leather (Kulit Sapi Asli) & High Grade PU Leather',
      'Dimensi' => '10 x 6 cm (Tertutup) / Model Dompet Lipat Standar',
      'Fitur Dalam' => 'Gantungan Kunci Besi Putar, Slot STNK & Kartu, Kancing Snap Metal',
      'Pilihan Warna' => 'Cokelat Klasik, Hitam Pekat, Tan / Cokelat Muda Natural',
      'Pilihan Cetak Logo' => 'Deboss Emboss Panas, Laser Engraving Grafir Halus',
      'Garansi' => '30 Hari',
    ),
  ),
  23 => 
  array (
    'id' => 1100,
    'name' => 'Bantal Leher Travel Ergonomis',
    'subtitle' => 'Bantal leher travel ergonomis bentuk U berbahan velboa lembut dan busa memory empuk',
    'description' => 'Bantal leher travel bentuk U yang menopang leher dan kepala secara sempurna saat perjalanan jauh di mobil, kereta api, atau pesawat. Menggunakan kain luar velboa halus anti alergi dan isian silikon dacron/microbead empuk berdaya tahan tinggi.',
    'product_type' => 'single',
    'dimensions' => '30 x 30 x 10 cm',
    'custom_method' => 'Bordir Komputer Timbul, Sablon',
    'colors' => 
    array (
      0 => '#DC2626',
      1 => '#1E3A8A',
      2 => '#111827',
      3 => '#16A34A',
      4 => '#6B7280',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori' => 'Travel Accessories (Bantal Leher Bentuk U)',
      'Material Luar' => 'Kain Velboa / Yelvo Halus Lembut (Tidak Rontok & Hypoallergenic)',
      'Material Isian' => '100% Dakron Silikon Grade A (Empuk & Tidak Mudah Kempes)',
      'Dimensi' => '30 x 30 x 10 cm (Desain Ergonomis Dewasa)',
      'Fitur Tambahan' => 'Kancing Jepit Snap Depan agar Tidak Mudah Lepas Saat Dipakai',
      'Pilihan Warna' => 'Merah, Biru Navy, Hitam, Hijau, Abu-abu, Custom',
      'Pilihan Cetak Logo' => 'Bordir Komputer Halus & Timbul pada Bodi Bantal',
      'Garansi' => '30 Hari',
    ),
  ),
  24 => 
  array (
    'id' => 1101,
    'name' => 'Payung Lipat 3 Promosi',
    'subtitle' => 'Payung lipat 3 compact rangka kokoh anti angin dengan lapisan silver anti UV',
    'description' => 'Payung lipat 3 portabel berukuran ringkas saat ditutup sehingga praktis disimpan di dalam tas. Menggunakan kain pongee/polyester berkualitas dengan lapisan silver pelindung panas terik matahari (UV Protection) dan rangka besi kokoh anti karat.',
    'product_type' => 'single',
    'dimensions' => 'Diameter Buka 95 cm | Terlipat 24 cm',
    'custom_method' => 'Screen Printing Sablon 1-4 Sisi',
    'colors' => 
    array (
      0 => '#2563EB',
      1 => '#DC2626',
      2 => '#111827',
      3 => '#1E3A8A',
      4 => '#16A34A',
      5 => '#9CA3AF',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori' => 'Payung Promosi (Folding Umbrella)',
      'Tipe Payung' => 'Lipat 3 Compact Otomatis / Manual',
      'Dimensi' => 'Diameter Buka 95 cm | Panjang Saat Dilipat 24 cm',
      'Material Kain' => 'Polyester Pongee High Density + Silver Coating Anti UV',
      'Material Rangka' => 'Besi Hitam Anti Karat (Black Electroplated Steel)',
      'Pilihan Warna' => 'Biru, Merah, Hitam, Navy, Hijau, Silver',
      'Pilihan Cetak Logo' => 'Screen Printing Sablon 1-4 Sisi Panel Daun Payung',
      'Garansi' => '30 Hari',
    ),
  ),
  25 => 
  array (
    'id' => 1102,
    'name' => 'Kaos Wangki Polo Shirt Custom',
    'subtitle' => 'Kaos polo berkerah bahan lacoste CVC & katun pique lembut untuk gathering dan seragam santai',
    'description' => 'Kaos polo shirt kustom bergaya semi-formal yang elegan dan nyaman dipakai beraktivitas seharian. Memiliki pori-pori kain breathable dengan daya serap keringat tinggi, kerah rajut tebal anti melar, dan placket kancing yang rapi.',
    'product_type' => 'single',
    'dimensions' => 'Ukuran S, M, L, XL, XXL, 3XL',
    'custom_method' => 'Bordir Komputer, Sablon Rubber, DTF Printing',
    'colors' => 
    array (
      0 => '#1E3A8A',
      1 => '#111827',
      2 => '#F3F4F6',
      3 => '#DC2626',
      4 => '#EAB308',
      5 => '#16A34A',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori' => 'Polo Shirt Custom (Kaos Kerah Wangki)',
      'Pilihan Bahan' => 'Lacoste CVC (Katun Adem), Cotton Pique Premium, Lacoste PE, Combed Pique',
      'Pilihan Model' => 'Polo Lengan Pendek, Polo Lengan Panjang, Model Raglan, Kombinasi Rib Manset',
      'Peruntukan Acara' => 'Seragam Karyawan, Family Gathering Perusahaan, Komunitas, Event Pameran',
      'Ukuran Tersedia' => 'S, M, L, XL, XXL, 3XL (Standar Asian Fit)',
      'Pilihan Aplikasi Logo' => 'Bordir Komputer Rapi, Sablon Rubber / Plastisol, DTF Printing',
      'Garansi' => '30 Hari',
    ),
  ),
  26 => 
  array (
    'id' => 1103,
    'name' => 'Kaos Oblong Custom T-Shirt',
    'subtitle' => 'Kaos oblong sablon & printing bahan cotton combed 24s/30s adem dan katun bambu anti bakteri',
    'description' => 'Kaos oblong t-shirt kustom berbahan 100% serat katun combed alami yang halus, sejuk di kulit, dan tidak menerawang. Sangat ideal untuk kaos promosi event, seragam gathering komunitas, kaos kampanye, maupun merchandise distro.',
    'product_type' => 'single',
    'dimensions' => 'Ukuran S, M, L, XL, XXL, 3XL',
    'custom_method' => 'Sablon Plastisol, Rubber HD, DTF Digital Full Color',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#F3F4F6',
      2 => '#DC2626',
      3 => '#2563EB',
      4 => '#16A34A',
      5 => '#EAB308',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori' => 'Custom T-Shirt (Kaos Promosi & Event)',
      'Pilihan Bahan Kain' => 'Cotton Combed 30s (Ringan Adem), Combed 24s (Tebal Nyaman), Katun Bambu, Dryfit Olahraga',
      'Pilihan Model Kerah' => 'O-Neck (Bulat), V-Neck, Raglan 3/4, Kaos Hoodie, Jersey Sport',
      'Standar Jahitan' => 'Jahitan Rantai Pundak Standar Distro, Jahitan Obras Rapi & Kuat',
      'Ukuran Tersedia' => 'S, M, L, XL, XXL, 3XL (Unisex & Anak-anak)',
      'Pilihan Cetak Desain' => 'Sablon Plastisol, Discharge, Rubber HD, DTF Digital Full Color',
      'Garansi' => 'Garansi Sablon Anti Retak & Bahan Tidak Menyusut',
    ),
  ),
  27 => 
  array (
    'id' => 1104,
    'name' => 'Rompi Seragam & Rompi Safety Custom',
    'subtitle' => 'Rompi seragam kantor formal dan rompi proyek safety scotlite multifungsi saku banyak',
    'description' => 'Rompi kustom multifungsi yang cocok untuk seragam kantor semi-formal maupun operasional lapangan/proyek. Tersedia model rompi drill kasual, rompi taktikal saku banyak, serta rompi safety bergaris reflektor scotlite menyala dalam gelap.',
    'product_type' => 'single',
    'dimensions' => 'Ukuran M, L, XL, XXL, 3XL',
    'custom_method' => 'Bordir Komputer, Emblem Velcro, Sablon Reflektif',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#1E3A8A',
      2 => '#D97706',
      3 => '#16A34A',
      4 => '#6B7280',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori' => 'Rompi Custom (Vest / Rompi Safety / Rompi Formal)',
      'Pilihan Bahan' => 'American/Japan Drill, Parasut Taslan, Ripstop Taktikal, Jala/Mesh Breathable',
      'Pilihan Model' => 'Rompi Kantor Formal, Rompi Taktikal Cargo 4-6 Saku, Rompi Safety Proyek Scotlite',
      'Furing Bagian Dalam' => 'Furing Dormeuil England / Padding Busa Quilting Hangat',
      'Ukuran Tersedia' => 'M, L, XL, XXL, 3XL',
      'Pilihan Branding' => 'Bordir Komputer Rapat, Emblem Velcro Lepas-Pasang, Sablon Reflektif',
      'Garansi' => '30 Hari',
    ),
  ),
  28 => 
  array (
    'id' => 1105,
    'name' => 'Payung Golf & Payung Terbalik Promosi',
    'subtitle' => 'Payung golf jumbo dan payung terbalik (inverted) anti basah berbahan silver coating',
    'description' => 'Payung ukuran ekstra besar (jumbo) tipe Golf dan model Inverted (payung terbalik anti basah kabin mobil). Memiliki area daun payung yang sangat luas untuk eksposur branding logo perusahaan secara maksimal, didukung rangka fiberglass fleksibel anti patah saat terpaan angin kencang.',
    'product_type' => 'single',
    'dimensions' => '21 - 30 Inch (Diameter Buka 120 - 130 cm)',
    'custom_method' => 'Screen Printing Sablon Presisi',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#DC2626',
      2 => '#2563EB',
      3 => '#EA580C',
      4 => '#9CA3AF',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori' => 'Payung Golf Jumbo & Inverted Umbrella',
      'Pilihan Model' => 'Urbanite (Golf 30 Inch) & Utopia/Unity (Inverted / Terbalik C-Handle)',
      'Ukuran Daun' => 'Diameter Buka 120 - 130 cm (Ekstra Luas)',
      'Material Kain' => 'Double Layer Pongee Fabric / Silver Coating Anti UV',
      'Rangka & Gagang' => 'Fiberglass Fleksibel Tahan Angin Kencang + C-Shape Handle',
      'Pilihan Warna' => 'Hitam, Merah, Biru, Oranye, Silver',
      'Pilihan Cetak Logo' => 'Screen Printing Sablon Presisi di Seluruh Panel Daun',
      'Garansi' => '30 Hari',
    ),
  ),
  29 => 
  array (
    'id' => 1106,
    'name' => 'Kemeja Kerja & Seragam Kantor Custom',
    'subtitle' => 'Kemeja kerja kantor, seragam lapangan PDH/PDL, dan kombinasi batik dengan bordir komputer presisi',
    'description' => 'Kemeja seragam kustom untuk identitas profesional tim kerja kantor maupun staf lapangan. Menggunakan bahan kain drill tebal berkualitas yang adem, tidak mudah kusut, dan tahan cuci berkali-kali, didukung jahitan ganda rapi serta aplikasi bordir komputer akurat.',
    'product_type' => 'single',
    'dimensions' => 'Ukuran S, M, L, XL, XXL, 3XL',
    'custom_method' => 'Bordir Komputer, Polyflex, DTF Printing',
    'colors' => 
    array (
      0 => '#1E3A8A',
      1 => '#111827',
      2 => '#F3F4F6',
      3 => '#DC2626',
      4 => '#16A34A',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori' => 'Kemeja Seragam Kerja (PDH / PDL / Office Shirt)',
      'Pilihan Bahan Kain' => 'American Drill, Japan Drill, Taipan Tropical, Katun Oxford, Denim',
      'Varian Model' => 'Lengan Panjang, Lengan Pendek, Kemeja Kombinasi Batik, Kemeja Outdoor + Scotlite',
      'Opsi Detail Desain' => 'Kerah Kemeja, Manset Kancing, Saku Depan (1-2), Pita Reflektor Scotlite Safety',
      'Ukuran Tersedia' => 'S, M, L, XL, XXL, 3XL hingga Custom Size Chart',
      'Pilihan Bordir Logo' => 'Bordir Komputer Presisi Rapat & Timbul',
      'Garansi' => 'Garansi Kerapian Jahitan & Presisi Ukuran',
    ),
  ),
  30 => 
  array (
    'id' => 1107,
    'name' => 'Tas Ransel Laptop & Daypack Promosi',
    'subtitle' => 'Tas ransel backpack laptop multifungsi bahan cordura waterproof berdaya tampung besar',
    'description' => 'Tas ransel backpack kustom model rolltop dan ritsleting berkapasitas besar untuk kebutuhan kerja, kuliah, maupun seminar eksekutif. Dilengkapi kompartemen laptop berbusa tebal, kantong botol minum samping, dan busa punggung empuk berpori sirkulasi udara.',
    'product_type' => 'single',
    'dimensions' => '35 x 14 x 45 cm (20 - 25 Liter)',
    'custom_method' => 'Bordir Komputer, Sablon Rubber, Leather Patch Deboss',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#1E3A8A',
      2 => '#6B7280',
      3 => '#78350F',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori' => 'Tas Ransel Laptop (Backpack / Daypack)',
      'Pilihan Model Terpopuler' => 'Saturn (Rolltop Waterproof), Black Hole, Supernova, Mars (35 x 14 x 45 cm)',
      'Material Kain' => 'Cordura 1000D, Baby Ripstop Waterproof, Canvas Premium',
      'Kapasitas & Kompartemen' => 'Volume 20-25 Liter, Slot Laptop 14-15.6 Inch Busa Tebal',
      'Bantalan Punggung' => 'Air Mesh Foam Padding (Empuk & Anti Gerah)',
      'Pilihan Warna' => 'Hitam, Navy, Abu-abu, Cokelat, Kombinasi Warna',
      'Pilihan Aplikasi Logo' => 'Bordir Komputer Rapat, Sablon Rubber, Leather Patch Deboss',
      'Garansi' => '30 Hari',
    ),
  ),
  31 => 
  array (
    'id' => 1108,
    'name' => 'Pouch Organizer & Travel Dopp Kit',
    'subtitle' => 'Pouch organizer multifungsi bahan kanvas, kulit, dan ripstop tahan air untuk gadget & perlengkapan mandi',
    'description' => 'Pouch kustom serbaguna untuk menyimpan kabel, charger gadget, kosmetik, atau perlengkapan mandi saat traveling (dopp kit). Dibuat dari material pilihan tahan lama (kanvas tebal, kulit sintetis elegan, atau ripstop anti air) dengan zipper lancar dan tali pegangan praktis.',
    'product_type' => 'single',
    'dimensions' => '23 x 6 x 16 cm & 25 x 15 x 10 cm',
    'custom_method' => 'Bordir Komputer, Sablon High Density, Emboss Kulit',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#78350F',
      2 => '#1E3A8A',
      3 => '#6B7280',
      4 => '#15803D',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori' => 'Pouch & Travel Organizer (Dopp Kit)',
      'Pilihan Model' => 'Journey (Ripstop Outdoor), Odyssey (Kanvas Kombinasi Kulit), Streamline (Full Leather), Artisan Batik',
      'Dimensi Standar' => '23 x 6 x 16 cm & 25 x 15 x 10 cm',
      'Material Pilihan' => 'Kanvas Tebal, PU Leather Waterproof, Baby Ripstop Tahan Air, Kain Batik Tradisional',
      'Pilihan Warna' => 'Hitam, Cokelat, Navy, Abu-abu, Hijau Army',
      'Pilihan Cetak Logo' => 'Bordir Komputer, Sablon High Density, Emboss Kulit, Laser Engraving',
      'Garansi' => '30 Hari',
    ),
  ),
  32 => 
  array (
    'id' => 1109,
    'name' => 'Tas Selempang Casual & Travel Sling Bag',
    'subtitle' => 'Tas selempang bahu bergaya kasual dan ringkas untuk mobilitas tinggi dan jalan-jalan',
    'description' => 'Tas selempang (crossbody sling bag) modern dengan tali selempang webbing kokoh yang panjangnya dapat disesuaikan. Memiliki kompartemen utama yang lega untuk menyimpan dompet, paspor, tablet, smartphone, dan botol minum berukuran sedang.',
    'product_type' => 'single',
    'dimensions' => '27 x 6 x 16 cm & 40 x 10 x 30 cm',
    'custom_method' => 'Bordir Komputer, Sablon DTF, Leather Deboss',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#78350F',
      2 => '#1E3A8A',
      3 => '#6B7280',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori' => 'Tas Selempang (Casual Sling Bag / Crossbody Bag)',
      'Varian Desain' => 'Nebula (Kulit 16x10x25cm), Pluto (Kanvas Messenger 40x10x30cm), Earth, Venus',
      'Material Bahan' => 'Kulit PU Premium, Kanvas Cotton Tebal, Polyester Cordura',
      'Tali Selempang' => 'Webbing Tebal Kuat dengan Pengatur Panjang & Bantalan Bahu',
      'Pilihan Warna' => 'Hitam, Cokelat Kopi, Navy, Abu-abu Gelap',
      'Pilihan Cetak Logo' => 'Bordir Komputer, Sablon DTF, Leather Deboss',
      'Garansi' => '30 Hari',
    ),
  ),
  33 => 
  array (
    'id' => 1110,
    'name' => 'Tote Bag Kanvas & Blacu Promosi',
    'subtitle' => 'Tas jinjing kanvas, blacu ramah lingkungan, dan tote bag goni natural siap cetak desain custom',
    'description' => 'Tote bag jinjing ramah lingkungan yang sangat populer untuk suvenir seminar kit, merchandise pameran, dan tas belanja harian. Tersedia beragam pilihan bahan mulai dari blacu katun alami, kanvas tebal premium, bahan denim kasual, karung goni vintage, hingga spunbond ekonomis.',
    'product_type' => 'single',
    'dimensions' => '30 x 40 cm & 35 x 45 cm',
    'custom_method' => 'Sablon Rubber, DTF Full Color, Bordir Komputer',
    'colors' => 
    array (
      0 => '#F3F4F6',
      1 => '#111827',
      2 => '#1E3A8A',
      3 => '#78350F',
      4 => '#DC2626',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori' => 'Tote Bag Promosi & Shopping Bag',
      'Pilihan Material Bahan' => 'Kanvas Katun Premium (Tebal & Halus), Blacu Alami (Eco Friendly), Denim, Goni, Spunbond',
      'Pilihan Ukuran Standar' => '30 x 40 cm, 35 x 40 cm, 35 x 45 cm (Dengan / Tanpa Lebar Bawah Lipatan)',
      'Opsi Penutup' => 'Perekat Velcro, Kancing Magnet, atau Ritsleting (Zipper)',
      'Pilihan Warna' => 'Broken White (Krem Alami), Hitam, Navy, Cokelat Goni, Custom Warna',
      'Pilihan Cetak Logo' => 'Sablon Manual Rubber Presisi, DTF Full Color Resolusi Tinggi, Bordir',
      'Garansi' => 'Garansi Jahitan Kuat Menahan Beban hingga 10 Kg',
    ),
  ),
  34 => 
  array (
    'id' => 1111,
    'name' => 'Waist Bag & Chest Bag Taktikal',
    'subtitle' => 'Tas pinggang dan dada ringkas berbahan kulit/cordura untuk keamanan barang berharga saat bepergian',
    'description' => 'Waist bag dan chest bag trendi yang praktis dikenakan di pinggang maupun melintang di dada. Menjaga barang berharga (smartphone, dompet, kunci, dan kartu) tetap aman dan mudah dijangkau saat bepergian, bersepeda, maupun konser/event.',
    'product_type' => 'single',
    'dimensions' => '27 x 6 x 16 cm',
    'custom_method' => 'Emboss Deboss Kulit, Bordir Komputer, Sablon DTF',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#78350F',
      2 => '#1E3A8A',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori' => 'Tas Pinggang & Dada (Waist Bag / Bumbag / Chest Bag)',
      'Varian Model' => 'Andromeda (Kulit 27x6x16cm) & Jupiter (Kulit 27x6x16cm)',
      'Material Bahan' => 'PU Leather Premium Water Resistant / Cordura Anti Robek',
      'Kompartemen' => 'Kantong Utama Ritsleting + Kantong Belakang Rahasia Anti Maling',
      'Tali & Kunci' => 'Tali Webbing Tebal dengan Buckle Kunci Sodok Plastik / Logam Kokoh',
      'Pilihan Warna' => 'Hitam, Cokelat Klasik, Navy',
      'Pilihan Cetak Logo' => 'Emboss Deboss Kulit, Bordir Komputer, Sablon DTF',
      'Garansi' => '30 Hari',
    ),
  ),
  35 => 
  array (
    'id' => 1112,
    'name' => 'Ethnic Echo Gift Set',
    'subtitle' => 'Set gift set etnik batik Nusantara berpadu agenda kulit dan pulpen metal grafir',
    'description' => 'Cinderamata bernuansa budaya Nusantara yang memadukan keindahan kain batik tradisional dengan fungsionalitas modern untuk tamu VIP.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Buku Agenda Cover Batik Asli & Kulit PU A5',
      1 => 'Pulpen Metal Luxury Grafir Logo',
      2 => 'Gantungan Kunci Kulit Sapi Asli (Key Wallet)',
      3 => 'Hardbox Motif Batik Tradisional',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Gift Set Etnik Batik',
      'Minimum Order' => '50 Paket',
      'Pilihan Cetak Logo' => 'Deboss Panas, Laser Engraving, Foil Emas',
      'Waktu Pengerjaan' => '7 - 10 Hari Kerja',
    ),
  ),
  36 => 
  array (
    'id' => 1113,
    'name' => 'Supreme Spectra VIP All-in-One',
    'subtitle' => 'Paket gift set all-in-one terlengkap dengan smart tumbler LED, powerbank, TWS earphone, dan agenda',
    'description' => 'Paket gift set terlengkap dan termewah dengan koleksi gadget pintar: Smart Tumbler LED suhu, Powerbank Arden 10.000 mAh, TWS Earphone nirkabel, serta agenda kulit premium dalam hardbox eksklusif.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Smart Tumbler LED Suhu 500 ml Double Wall 304#SUS',
      1 => 'Powerbank Arden Real Capacity 10.000 mAh Fast Charge',
      2 => 'TWS Bluetooth Earphone Nirkabel Model Hype',
      3 => 'Buku Agenda Kulit PU A5 Pengunci Magnetik',
      4 => 'Pulpen Metal Twist Action Luxury',
      5 => 'Hardbox VIP Mewah dengan Busa Beludru Spons Presisi',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Supreme Spectra All-in-One',
      'Garansi Gadget' => '1 Tahun / 18 Bulan',
      'Minimum Order' => '50 Paket',
      'Pilihan Cetak Logo' => 'Laser Engraving Emas/Silver pada Seluruh Logam',
    ),
  ),
  37 => 
  array (
    'id' => 1114,
    'name' => 'Synergi Seminar Package Komplit',
    'subtitle' => 'Paket seminar kit sinergi komplit dengan tas ransel laptop, agenda kulit, tumbler, dan lanyard',
    'description' => 'Paket seminar kit serba lengkap untuk konferensi besar dan pelatihan manajemen, memberikan perlengkapan kerja fungsional yang awet digunakan jangka panjang.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Tas Ransel Laptop / Totebag Kanvas Tebal',
      1 => 'Buku Agenda Kulit PU A5',
      2 => 'Tumbler Stainless Vacuum 500 ml',
      3 => 'Tali Lanyard ID Card Sublimasi',
      4 => 'Pulpen Metal Grafir Logo',
      5 => 'Pin Button 44 mm',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Synergi Seminar Package',
      'Minimum Order' => '50 Paket',
      'Pilihan Cetak Logo' => 'Bordir Ransel, Grafir Tumbler & Pulpen, Sablon Agenda',
      'Waktu Pengerjaan' => '7 - 10 Hari Kerja',
    ),
  ),
  38 => 
  array (
    'id' => 1115,
    'name' => 'Bluetooth Speaker Portable',
    'subtitle' => 'Speaker bluetooth portabel wireless berkualitas audio jernih dan bodi compact elegan',
    'description' => 'Speaker bluetooth portabel nirkabel dengan koneksi stabil dan jangkauan luas. Menghasilkan suara jernih bertenaga dengan daya tahan baterai hingga 2-3 jam. Sangat cocok untuk suvenir eksekutif, apresiasi klien, dan hadiah akhir tahun perusahaan.',
    'product_type' => 'single',
    'dimensions' => 'Diameter 80 mm / 123 x 62 mm',
    'custom_method' => 'Screen Printing, Laser Engraving, Digital Printing',
    'colors' => 
    array (
      0 => '#9CA3AF',
      1 => '#111827',
      2 => '#F3F4F6',
      3 => '#D97706',
      4 => '#FB7185',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Portable Bluetooth Speaker (Aluminium / ABS Plastic)',
      'Pilihan Model' => 'Beat, Blastube, Bounce (Aluminium), Bliss, Bolt, Blissely (Aluminium)',
      'Kapasitas Baterai' => '300 - 600 mAh',
      'Durasi Pemakaian' => '2 - 3 Jam Aktif',
      'Pilihan Warna' => 'Silver, Hitam, Putih, Gold, Rose Gold',
      'Pilihan Cetak Logo' => 'Screen Printing, Laser Engraving, Digital Printing',
      'Garansi' => '1 Tahun',
    ),
  ),
  39 => 
  array (
    'id' => 1116,
    'name' => 'Flashdisk OTG Orbit',
    'subtitle' => 'Flashdisk OTG swivel metal 360 derajat dual konektor USB & Micro USB',
    'description' => 'Flashdisk OTG Orbit terbuat dari material metal tangguh dengan mekanisme swivel putar 360 derajat tanpa tutup lepas. Dilengkapi dual konektor (USB standar & Micro USB) untuk kemudahan transfer data dari komputer ke smartphone secara instan.',
    'product_type' => 'single',
    'dimensions' => '68 x 16 x 10 mm',
    'custom_method' => 'Screen Printing, Laser Engraving, Digital Printing',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#9CA3AF',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Flashdisk OTG (Metal)',
      'Dimensi' => '68 x 16 x 10 mm',
      'Kapasitas Tersedia' => '16 GB, 32 GB',
      'Konektor' => 'Dual Interface (USB 2.0 & Micro USB OTG)',
      'Pilihan Warna' => 'Hitam, Silver',
      'Pilihan Cetak Logo' => 'Screen Printing, Laser Engraving, Digital Printing',
      'Garansi' => 'Lifetime Warranty (Seumur Hidup)',
    ),
  ),
  40 => 
  array (
    'id' => 1117,
    'name' => 'Tas Laptop & Sleeve Eksklusif',
    'subtitle' => 'Tas jinjing laptop dengan busa pelindung tebal anti benturan dan kompartemen fungsional',
    'description' => 'Tas laptop jinjing multifungsi yang dirancang untuk melindungi perangkat laptop dari benturan fisik dan cipratan air. Dilengkapi kompartemen depan terpisah untuk charger, kabel, mouse, smartphone, dan berkas kerja.',
    'product_type' => 'single',
    'dimensions' => 'Laptop 13 - 15.6 Inch',
    'custom_method' => 'Bordir Komputer, Sablon, DTF Printing, Leather Patch Deboss',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#6B7280',
      2 => '#1E3A8A',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori' => 'Laptop Bag & Protective Sleeve',
      'Kapasitas Ukuran Laptop' => '13 - 15.6 Inch',
      'Material Eksterior' => 'Polyester Water Repellent / Cordura Tahan Air',
      'Material Interior' => 'Soft Velvet Lining + Foam Shockproof',
      'Pilihan Warna' => 'Hitam, Abu-abu, Navy',
      'Pilihan Cetak Logo' => 'Bordir Komputer, DTF Printing, Leather Patch Deboss',
      'Garansi' => '30 Hari',
    ),
  ),
  41 => 
  array (
    'id' => 1118,
    'name' => 'Wireless Mouse Ergonomis',
    'subtitle' => 'Mouse wireless 2.4 GHz berdesain kontur ergonomis dan sensor optik presisi',
    'description' => 'Wireless mouse modern dengan frekuensi nirkabel 2.4 GHz dan nano receiver USB plug-and-play. Desain berkontur ergonomis memastikan kenyamanan optimal selama jam kerja panjang di kantor.',
    'product_type' => 'single',
    'dimensions' => 'Kontur Ergonomis Universal',
    'custom_method' => 'Screen Printing, Digital Printing',
    'colors' => 
    array (
      0 => '#F3F4F6',
      1 => '#111827',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori' => 'Computer Accessories (Wireless Mouse)',
      'Konektivitas' => 'Wireless 2.4 GHz (Nano USB Receiver)',
      'Varian Model' => 'Motion, Mingle, Meridian',
      'Material' => 'ABS Plastic Premium',
      'Pilihan Warna' => 'Putih, Hitam',
      'Pilihan Cetak Logo' => 'Screen Printing, Digital Printing',
      'Garansi' => '1 Tahun',
    ),
  ),
  42 => 
  array (
    'id' => 1119,
    'name' => 'Powerbank Arden Real Capacity',
    'subtitle' => 'Powerbank Arden kapasitas riil bergaransi resmi 18 bulan dengan fitur proteksi kelistrikan aman',
    'description' => 'Power Bank Arden dirancang dengan standar kualitas tinggi berkapasitas murni (Real Capacity). Dilengkapi proteksi IC cerdas (over-charge, over-discharge, short circuit protection). Tersedia pilihan kapasitas dari 2.000 hingga 10.000 mAh dengan opsi LED display dan bodi premium.',
    'product_type' => 'single',
    'dimensions' => 'Slim & Ergonomis (Beragam Ukuran)',
    'custom_method' => 'Screen Printing, Laser Engraving, Digital Printing',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#F3F4F6',
      2 => '#9CA3AF',
      3 => '#D97706',
      4 => '#78350F',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Merek' => 'Power Bank Arden (Real Capacity)',
      'Kapasitas Tersedia' => '5.000 mAh, 5.200 mAh, 8.000 mAh, 10.000 mAh',
      'Pilihan Model' => 'Pathway, Prodigy, Polarcharge, Propel, Plutos, Phantom, Polaris, Pioneer, Phenom, Portal, Pulse, Photon, Pact, Prism, Prower (LED), Pandora',
      'Material Bodi' => 'Aluminium, ABS Plastic, Finishing Leather',
      'Fitur Unggulan' => 'Real Capacity, Dual Output, Indikator Baterai LED / Digital Display',
      'Pilihan Cetak Logo' => 'Screen Printing, Laser Engraving, Digital Printing',
      'Garansi Resmi' => '18 Bulan',
    ),
  ),
  43 => 
  array (
    'id' => 1120,
    'name' => 'TWS Bluetooth Earphone (Hype)',
    'subtitle' => 'Earphone nirkabel True Wireless Stereo (TWS) dengan audio jernih dan charging case elegan',
    'description' => 'Earphone TWS nirkabel model Hype berdesain compact dan fitting telinga ergonomis. Dilengkapi charging case berdaya simpan baterai praktis, kontrol sentuh responsif, dan kualitas mikrofon jernih untuk panggilan telepon maupun mendengarkan musik.',
    'product_type' => 'single',
    'dimensions' => '38,3 x 22,6 x 21,7 mm',
    'custom_method' => 'Screen Printing, Digital Printing',
    'colors' => 
    array (
      0 => '#F3F4F6',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori' => 'True Wireless Stereo (TWS) Bluetooth Headset',
      'Dimensi Earphone' => '38,3 x 22,6 x 21,7 mm',
      'Material' => 'ABS Plastic Food Grade Safe',
      'Daya Tahan Baterai' => 'Sekitar 3 Jam (Dapat diisi ulang via Charging Case)',
      'Pilihan Warna' => 'Putih',
      'Pilihan Cetak Logo' => 'Screen Printing, Digital Printing pada Charging Case',
      'Garansi' => '1 Tahun',
    ),
  ),
  44 => 
  array (
    'id' => 1121,
    'name' => 'Universal Travel Adapter',
    'subtitle' => 'Universal all-in-one travel adapter dengan dual USB port untuk kompatibilitas lebih dari 150 negara',
    'description' => 'Colokan adaptor perjalanan all-in-one yang kompatibel dengan berbagai standar outlet internasional (US, UK, EU, AU). Dilengkapi port charger USB terintegrasi dan safety shutter pengaman lonjakan arus listrik, sangat penting untuk suvenir perjalanan dinas maupun event luar negeri.',
    'product_type' => 'single',
    'dimensions' => '60 x 50 x 69 mm / 60 x 55 x 45 mm',
    'custom_method' => 'Screen Printing, Digital Printing',
    'colors' => 
    array (
      0 => '#F3F4F6',
      1 => '#111827',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori' => 'Universal Travel Adapter',
      'Kompatibilitas Outlet' => 'US / UK / EU / AU (Lebih dari 150 Negara)',
      'Varian Model' => 'Traverse (Max 2.1A), Triumph (Max 2.1A), Translink (Max 1A), Toggle (Max 1A)',
      'Input Listrik' => '100 - 240V AC',
      'Fitur Keamanan' => 'Built-in Surge Protector & Child Safety Shutter',
      'Pilihan Warna' => 'Putih, Hitam',
      'Pilihan Cetak Logo' => 'Screen Printing, Digital Printing',
      'Garansi' => '1 Tahun',
    ),
  ),
  45 => 
  array (
    'id' => 1122,
    'name' => 'Wilton SM',
    'subtitle' => 'Lunch Box susun praktis dan higienis dengan material PS & PP berkualitas',
    'description' => 'Kotak makan Wilton SM berkapasitas 1100 ml berbahan kombinasi PS & PP aman (food grade), cocok untuk kebutuhan merchandise kantor, seminar kit, maupun hampers promosi.',
    'product_type' => 'single',
    'dimensions' => '20,5 x 12,5 x 7,5 cm',
    'custom_method' => 'Screen Printing',
    'colors' => 
    array (
      0 => '#1E3A8A',
      1 => '#DC2626',
      2 => '#16A34A',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Lunch Box (PS & PP Food Grade)',
      'Dimensi' => '20,5 x 12,5 x 7,5 cm',
      'Kapasitas' => '1100 ml',
      'Pilihan Warna' => 'Biru, Merah, Hijau',
      'Pilihan Cetak Logo' => 'Screen Printing',
      'Garansi' => '30 Hari',
    ),
  ),
  46 => 
  array (
    'id' => 1123,
    'name' => 'Wilton',
    'subtitle' => 'Kotak makan minimalis dan ergonomis berbahan AS & PP food grade',
    'description' => 'Lunch box Wilton berkapasitas 600 ml dengan material AS & PP yang ringkas, praktis dibawa bepergian, dan siap dikustomisasi cetak logo brand perusahaan.',
    'product_type' => 'single',
    'dimensions' => '22 x 7 x 7 cm',
    'custom_method' => 'Screen Printing',
    'colors' => 
    array (
      0 => '#1E3A8A',
      1 => '#16A34A',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Lunch Box (AS & PP Food Grade)',
      'Dimensi' => '22 x 7 x 7 cm',
      'Kapasitas' => '600 ml',
      'Pilihan Warna' => 'Biru, Hijau',
      'Pilihan Cetak Logo' => 'Screen Printing',
      'Garansi' => '30 Hari',
    ),
  ),
  47 => 
  array (
    'id' => 1124,
    'name' => 'Ace',
    'subtitle' => 'Botol minum sport aluminium tangguh dengan tutup flip handle praktis',
    'description' => 'Botol minum aluminium Ace berkapasitas 630 ml dengan tutup flip praktis dan ring handle ergonomis. Sangat cocok untuk kegiatan olahraga, aktivitas outdoor, dan suvenir promosi.',
    'product_type' => 'single',
    'dimensions' => '21 x 7,2 cm',
    'custom_method' => 'Screen Printing, Laser Engraving',
    'colors' => 
    array (
      0 => '#DC2626',
      1 => '#111827',
      2 => '#16A34A',
      3 => '#2563EB',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Sport Bottle (Aluminium)',
      'Dimensi' => '21 x 7,2 cm',
      'Kapasitas' => '630 ml',
      'Pilihan Warna' => 'Merah, Hitam, Hijau, Biru',
      'Pilihan Cetak Logo' => 'Screen Printing, Laser Engraving',
      'Garansi' => '30 Hari',
    ),
  ),
  48 => 
  array (
    'id' => 1125,
    'name' => 'Arizona',
    'subtitle' => 'Termos botol stainless steel 18/8 premium berdesain clean & modern',
    'description' => 'Termos botol Arizona menggunakan material stainless steel food-grade 18/8 berkualitas tinggi dengan kapasitas 600 ml. Dilengkapi tutup loop handle elegan untuk aktivitas harian.',
    'product_type' => 'single',
    'dimensions' => '25 x 7,5 x 7,5 cm',
    'custom_method' => 'Screen Printing, Laser Engraving',
    'colors' => 
    array (
      0 => '#9CA3AF',
      1 => '#78350F',
      2 => '#15803D',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Termos Stainless (18/8 Stainless Steel)',
      'Dimensi' => '25 x 7,5 x 7,5 cm',
      'Kapasitas' => '600 ml',
      'Pilihan Warna' => 'Silver, Cokelat, Hijau',
      'Pilihan Cetak Logo' => 'Screen Printing, Laser Engraving',
      'Garansi' => '30 Hari',
    ),
  ),
  49 => 
  array (
    'id' => 1126,
    'name' => 'Caffino',
    'subtitle' => 'Car mug tumbler double-wall stainless dengan pegangan ergonomis',
    'description' => 'Tumbler mug Caffino dirancang dengan konstruksi double-wall stainless steel dan grip pegangan kokoh, menjaga suhu kopi atau teh hangat lebih lama di meja kerja atau mobil.',
    'product_type' => 'single',
    'dimensions' => '16 x 8 cm',
    'custom_method' => 'Screen Printing, Laser Engraving',
    'colors' => 
    array (
      0 => '#111827',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Car Mug Tumbler (Double Wall Stainless Steel)',
      'Dimensi' => '16 x 8 cm',
      'Kapasitas' => '450 ml',
      'Pilihan Warna' => 'Hitam',
      'Pilihan Cetak Logo' => 'Screen Printing, Laser Engraving',
      'Garansi' => '30 Hari',
    ),
  ),
  50 => 
  array (
    'id' => 1127,
    'name' => 'Clique',
    'subtitle' => 'Office cup tumbler stainless 304 dengan penutup sedotan praktis',
    'description' => 'Office cup modern Clique berbahan 304#SUS berkapasitas 500 ml, dilengkapi sedotan stainless dan handle ergonomis, pilihan sempurna untuk suvenir korporat eksekutif.',
    'product_type' => 'single',
    'dimensions' => '12 x 8 cm',
    'custom_method' => 'Screen Printing, Laser Engraving',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#F3F4F6',
      2 => '#15803D',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Office Cup Tumbler (304#SUS Stainless Steel)',
      'Dimensi' => '12 x 8 cm',
      'Kapasitas' => '500 ml',
      'Pilihan Warna' => 'Hitam, Putih, Hijau',
      'Pilihan Cetak Logo' => 'Screen Printing, Laser Engraving',
      'Garansi' => '30 Hari',
    ),
  ),
  51 => 
  array (
    'id' => 1128,
    'name' => 'Cresta',
    'subtitle' => 'Office mug tumbler 500 ml kombinasi 304#SUS dengan sedotan stainless',
    'description' => 'Cresta office mug berkapasitas 500 ml menggabungkan interior 304#SUS food grade dengan exterior PP elegan serta sedotan stainless, nyaman untuk menemani jam kerja kantor.',
    'product_type' => 'single',
    'dimensions' => '13 x 7,5 cm',
    'custom_method' => 'Screen Printing',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#F3F4F6',
      2 => '#6B7280',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Office Cup Tumbler (304#SUS / PP Food Grade)',
      'Dimensi' => '13 x 7,5 cm',
      'Kapasitas' => '500 ml',
      'Pilihan Warna' => 'Hitam, Putih, Abu-abu',
      'Pilihan Cetak Logo' => 'Screen Printing',
      'Garansi' => '30 Hari',
    ),
  ),
  52 => 
  array (
    'id' => 1129,
    'name' => 'Cuparo',
    'subtitle' => 'Tumbler coffee vacuum flask double-wall 304 berdesain bevel minimalis',
    'description' => 'Tumbler Cuparo hadir dengan insulasi double-wall 304#SUS berkapasitas 500 ml, pas di cup holder mobil dan sangat diminati untuk suvenir kantor bergaya estetik.',
    'product_type' => 'single',
    'dimensions' => '16 x 7,2 cm',
    'custom_method' => 'Screen Printing, Laser Engraving',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#2563EB',
      2 => '#F3F4F6',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Vacuum Flask Coffee Tumbler (Double Wall 304#SUS)',
      'Dimensi' => '16 x 7,2 cm',
      'Kapasitas' => '500 ml',
      'Pilihan Warna' => 'Hitam, Biru, Putih',
      'Pilihan Cetak Logo' => 'Screen Printing, Laser Engraving',
      'Garansi' => '30 Hari',
    ),
  ),
  53 => 
  array (
    'id' => 1130,
    'name' => 'Cuppa',
    'subtitle' => 'Mug kopi vacuum flask double-wall 304#SUS dengan handle ramping modern',
    'description' => 'Mug Cuppa berbahan double wall 304#SUS mempertahankan minuman panas atau dingin tahan lama. Tersedia ukuran 350 ml dan 500 ml, cocok sebagai suvenir meja kantor.',
    'product_type' => 'single',
    'dimensions' => '12 x 9 cm (350 ml) / 15,5 x 9 cm (500 ml)',
    'custom_method' => 'Screen Printing, Laser Engraving',
    'colors' => 
    array (
      0 => '#DC2626',
      1 => '#111827',
      2 => '#D97706',
      3 => '#F3F4F6',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Vacuum Flask Mug (Double Wall 304#SUS)',
      'Dimensi' => '12 x 9 cm (350 ml) / 15,5 x 9 cm (500 ml)',
      'Kapasitas' => '350 ml & 500 ml',
      'Pilihan Warna' => 'Merah, Hitam, Gold, Putih',
      'Pilihan Cetak Logo' => 'Screen Printing, Laser Engraving',
      'Garansi' => '30 Hari',
    ),
  ),
  54 => 
  array (
    'id' => 1131,
    'name' => 'Daytona',
    'subtitle' => 'Travel tumbler aerodinamis berbahan PP dengan tutup flip sporty',
    'description' => 'Tumbler Daytona 430 ml berbahan PP berkualitas dengan aksen warna sporty pada tutupnya. Pilihan terfavorit untuk seminar kit dan acara promosi massal.',
    'product_type' => 'single',
    'dimensions' => '21 x 7,5 x 6,5 cm',
    'custom_method' => 'Screen Printing',
    'colors' => 
    array (
      0 => '#2563EB',
      1 => '#16A34A',
      2 => '#DC2626',
      3 => '#EAB308',
      4 => '#6B7280',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Travel Tumbler (PP Food Grade)',
      'Dimensi' => '21 x 7,5 x 6,5 cm',
      'Kapasitas' => '430 ml',
      'Pilihan Warna' => 'Biru, Hijau, Merah, Kuning, Abu-abu',
      'Pilihan Cetak Logo' => 'Screen Printing',
      'Garansi' => '30 Hari',
    ),
  ),
  55 => 
  array (
    'id' => 1132,
    'name' => 'Florida',
    'subtitle' => 'Botol minum sport transparan dengan flip cap warna cerah',
    'description' => 'Botol minum Florida 560 ml berbahan AS+PP transparan dengan aneka pilihan warna cerah pada tutup flip. Cocok untuk event olahraga, gathering, dan suvenir sekolah/kampus.',
    'product_type' => 'single',
    'dimensions' => '22 x 7 x 7 cm',
    'custom_method' => 'Screen Printing',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#7C3AED',
      2 => '#06B6D4',
      3 => '#EA580C',
      4 => '#2563EB',
      5 => '#16A34A',
      6 => '#DC2626',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Sport Bottle (AS + PP Food Grade)',
      'Dimensi' => '22 x 7 x 7 cm',
      'Kapasitas' => '560 ml',
      'Pilihan Warna' => 'Hitam, Ungu, Turkish, Oranye, Biru, Hijau, Merah',
      'Pilihan Cetak Logo' => 'Screen Printing',
      'Garansi' => '30 Hari',
    ),
  ),
  56 => 
  array (
    'id' => 1133,
    'name' => 'Galaxy',
    'subtitle' => 'Vacuum tumbler stainless 18/8 dengan pegangan handle lebar kokoh',
    'description' => 'Galaxy vacuum tumbler 600 ml hadir dengan konstruksi tangguh 18/8 stainless steel, pegangan ergonomis lebar, dan tutup transparan anti tumpah.',
    'product_type' => 'single',
    'dimensions' => '19,8 x 11 x 7,3 cm',
    'custom_method' => 'Screen Printing, Laser Engraving',
    'colors' => 
    array (
      0 => '#6B7280',
      1 => '#06B6D4',
      2 => '#DC2626',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Vacuum Tumbler Handle (18/8 Stainless Steel)',
      'Dimensi' => '19,8 x 11 x 7,3 cm',
      'Kapasitas' => '600 ml',
      'Pilihan Warna' => 'Abu-abu, Turkish, Merah',
      'Pilihan Cetak Logo' => 'Screen Printing, Laser Engraving',
      'Garansi' => '30 Hari',
    ),
  ),
  57 => 
  array (
    'id' => 1134,
    'name' => 'Gamma',
    'subtitle' => 'Vacuum tumbler slim minimalis berbahan stainless steel 18/8',
    'description' => 'Gamma tumbler memiliki siluet ramping (slim) berkapasitas 320 ml dengan balutan material 18/8 stainless steel mewah, pas di dalam saku tas kerja.',
    'product_type' => 'single',
    'dimensions' => '22,6 x 6 x 6 cm',
    'custom_method' => 'Screen Printing, Laser Engraving',
    'colors' => 
    array (
      0 => '#D97706',
      1 => '#374151',
      2 => '#9CA3AF',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Slim Vacuum Tumbler (18/8 Stainless Steel)',
      'Dimensi' => '22,6 x 6 x 6 cm',
      'Kapasitas' => '320 ml',
      'Pilihan Warna' => 'Gold, Dark Gray, Gray',
      'Pilihan Cetak Logo' => 'Screen Printing, Laser Engraving',
      'Garansi' => '30 Hari',
    ),
  ),
  58 => 
  array (
    'id' => 1135,
    'name' => 'Indigo',
    'subtitle' => 'Botol aluminium outdoor tahan banting dengan gantungan carabiner',
    'description' => 'Botol aluminium Indigo 600 ml dilengkapi base silikon pelindung benturan dan tutup kait carabiner, sangat ideal untuk aktivitas traveling, komunitas, dan lapangan.',
    'product_type' => 'single',
    'dimensions' => '22 x 7,5 x 7,5 cm',
    'custom_method' => 'Screen Printing, Laser Engraving',
    'colors' => 
    array (
      0 => '#EA580C',
      1 => '#2563EB',
      2 => '#16A34A',
      3 => '#DC2626',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Outdoor Bottle (Aluminium + PP)',
      'Dimensi' => '22 x 7,5 x 7,5 cm',
      'Kapasitas' => '600 ml',
      'Pilihan Warna' => 'Oranye, Biru, Hijau, Merah',
      'Pilihan Cetak Logo' => 'Screen Printing, Laser Engraving',
      'Garansi' => '30 Hari',
    ),
  ),
  59 => 
  array (
    'id' => 1136,
    'name' => 'Jazz',
    'subtitle' => 'Tumbler stainless sporty 750 ml dengan sistem one-touch button cap',
    'description' => 'Tumbler Jazz 750 ml memadukan bodi stainless 210SS dengan tutup flip bertombol praktis untuk minum cepat saat olahraga atau perjalanan jauh.',
    'product_type' => 'single',
    'dimensions' => '22,2 x 7,5 x 7,5 cm',
    'custom_method' => 'Screen Printing, Laser Engraving',
    'colors' => 
    array (
      0 => '#9CA3AF',
      1 => '#111827',
      2 => '#F3F4F6',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Sport Tumbler (210SS + PP)',
      'Dimensi' => '22,2 x 7,5 x 7,5 cm',
      'Kapasitas' => '750 ml',
      'Pilihan Warna' => 'Silver, Hitam, Putih',
      'Pilihan Cetak Logo' => 'Screen Printing, Laser Engraving',
      'Garansi' => '30 Hari',
    ),
  ),
  60 => 
  array (
    'id' => 1137,
    'name' => 'Jupiter',
    'subtitle' => 'Vacuum flask klasik double 304SS dengan cangkir tutup multifungsi',
    'description' => 'Termos Jupiter berinsulasi double 304 stainless steel dengan kapasitas 350 ml. Tutup atas berfungsi ganda sebagai cangkir minum yang higienis.',
    'product_type' => 'single',
    'dimensions' => '20,5 x 6,8 x 6,8 cm',
    'custom_method' => 'Screen Printing',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#2563EB',
      2 => '#EC4899',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Vacuum Flask Cup Lid (Double 304 Stainless Steel)',
      'Dimensi' => '20,5 x 6,8 x 6,8 cm',
      'Kapasitas' => '350 ml',
      'Pilihan Warna' => 'Hitam, Biru, Pink',
      'Pilihan Cetak Logo' => 'Screen Printing',
      'Garansi' => '30 Hari',
    ),
  ),
  61 => 
  array (
    'id' => 1138,
    'name' => 'Mars',
    'subtitle' => 'Lowball tumbler stainless 18/8 kokoh berkapasitas 350 ml',
    'description' => 'Tumbler Mars berdesain cangkir lowball 350 ml berbahan 18/8 stainless steel tahan karat dengan tutup bening berlubang minum, mantap digenggam.',
    'product_type' => 'single',
    'dimensions' => '15 x 9,5 x 7,3 cm',
    'custom_method' => 'Screen Printing, Laser Engraving',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#DC2626',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Lowball Tumbler (18/8 Stainless Steel)',
      'Dimensi' => '15 x 9,5 x 7,3 cm',
      'Kapasitas' => '350 ml',
      'Pilihan Warna' => 'Hitam, Merah',
      'Pilihan Cetak Logo' => 'Screen Printing, Laser Engraving',
      'Garansi' => '30 Hari',
    ),
  ),
  62 => 
  array (
    'id' => 1139,
    'name' => 'Miami Infused',
    'subtitle' => 'Botol minum bening dengan infuser filter buah-buahan segar',
    'description' => 'Botol Miami Infused 500 ml dilengkapi wadah saringan sari buah di dalamnya, membantu gaya hidup sehat dengan infused water segar setiap hari.',
    'product_type' => 'single',
    'dimensions' => '22 x 6,5 x 6,5 cm',
    'custom_method' => 'Screen Printing',
    'colors' => 
    array (
      0 => '#2563EB',
      1 => '#16A34A',
      2 => '#DC2626',
      3 => '#EA580C',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Infused Water Bottle (AS Food Grade)',
      'Dimensi' => '22 x 6,5 x 6,5 cm',
      'Kapasitas' => '500 ml',
      'Pilihan Warna' => 'Biru, Hijau, Merah, Oranye',
      'Pilihan Cetak Logo' => 'Screen Printing',
      'Garansi' => '30 Hari',
    ),
  ),
  63 => 
  array (
    'id' => 1140,
    'name' => 'Omega',
    'subtitle' => 'Termos vacuum flask 18/8 stainless berdesain futuristik dengan strap',
    'description' => 'Vacuum flask Omega 500 ml berbahan premium 18/8 stainless steel dengan tutup gagang bersudut modern, memberikan retensi suhu panas/dingin maksimal.',
    'product_type' => 'single',
    'dimensions' => '25,2 x 8,7 x 6,9 cm',
    'custom_method' => 'Screen Printing, Laser Engraving',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#9CA3AF',
      2 => '#F3F4F6',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Modern Vacuum Flask (18/8 Stainless Steel)',
      'Dimensi' => '25,2 x 8,7 x 6,9 cm',
      'Kapasitas' => '500 ml',
      'Pilihan Warna' => 'Hitam, Silver, Putih',
      'Pilihan Cetak Logo' => 'Screen Printing, Laser Engraving',
      'Garansi' => '30 Hari',
    ),
  ),
  64 => 
  array (
    'id' => 1141,
    'name' => 'Pacific',
    'subtitle' => 'Botol vacuum ekstra besar 900 ml berbahan 18/8 stainless steel',
    'description' => 'Botol termos Pacific berkapasitas besar 900 ml untuk hidrasi seharian penuh. Berbahan 18/8 stainless steel food grade dengan handle lipat tangguh.',
    'product_type' => 'single',
    'dimensions' => '27,5 x 11 x 9 cm',
    'custom_method' => 'Screen Printing, Laser Engraving',
    'colors' => 
    array (
      0 => '#9CA3AF',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Large Vacuum Bottle (18/8 Stainless Steel)',
      'Dimensi' => '27,5 x 11 x 9 cm',
      'Kapasitas' => '900 ml',
      'Pilihan Warna' => 'Silver',
      'Pilihan Cetak Logo' => 'Screen Printing, Laser Engraving',
      'Garansi' => '30 Hari',
    ),
  ),
  65 => 
  array (
    'id' => 1142,
    'name' => 'Roswell',
    'subtitle' => 'Termos vacuum flask one-push button berinsulasi inner 304SS',
    'description' => 'Termos Roswell mengusung sistem tutup kunci one-push lock berinsulasi inner 304SS, menjaga minuman tetap higienis, kedap udara, dan anti bocor.',
    'product_type' => 'single',
    'dimensions' => '21 x 5,7 cm (300ml) / 23 x 6 cm (450ml)',
    'custom_method' => 'Screen Printing, Laser Engraving',
    'colors' => 
    array (
      0 => '#D97706',
      1 => '#F3F4F6',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'One-Push Vacuum Flask (Inner 304SS, Outer 201SS)',
      'Dimensi' => '21 x 5,7 cm (300ml) / 23 x 6 cm (450ml)',
      'Kapasitas' => '300 ml & 450 ml',
      'Pilihan Warna' => 'Gold, Putih',
      'Pilihan Cetak Logo' => 'Screen Printing, Laser Engraving',
      'Garansi' => '30 Hari',
    ),
  ),
  66 => 
  array (
    'id' => 1143,
    'name' => 'Subway',
    'subtitle' => 'Travel tumbler ringkas 350 ml berbahan PP dengan lid slide praktis',
    'description' => 'Tumbler Subway 350 ml berdesain simpel dan clean, sangat cocok untuk suvenir coffee cup take-away acara kantor, seminar, atau peluncuran produk.',
    'product_type' => 'single',
    'dimensions' => '15,5 x 7 x 7 cm',
    'custom_method' => 'Screen Printing',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#F3F4F6',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Travel Tumbler Minimalis (PP Food Grade)',
      'Dimensi' => '15,5 x 7 x 7 cm',
      'Kapasitas' => '350 ml',
      'Pilihan Warna' => 'Hitam, Putih',
      'Pilihan Cetak Logo' => 'Screen Printing',
      'Garansi' => '30 Hari',
    ),
  ),
  67 => 
  array (
    'id' => 1144,
    'name' => 'Tactile',
    'subtitle' => 'Vacuum flask 500 ml double wall 304#SUS dengan loop handle portabel',
    'description' => 'Vacuum flask Tactile 500 ml berinsulasi double-wall 304#SUS, dilengkapi tutup pegangan loop cincin kokoh untuk kenyamanan mobilitas tinggi.',
    'product_type' => 'single',
    'dimensions' => '25 x 7 cm',
    'custom_method' => 'Screen Printing, Laser Engraving, Digital Printing',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#2563EB',
      2 => '#DC2626',
      3 => '#6B7280',
      4 => '#F3F4F6',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Loop Handle Vacuum Flask (Double Wall 304#SUS)',
      'Dimensi' => '25 x 7 cm',
      'Kapasitas' => '500 ml',
      'Pilihan Warna' => 'Hitam, Biru, Merah, Abu-abu, Putih',
      'Pilihan Cetak Logo' => 'Screen Printing, Laser Engraving, Digital Print',
      'Garansi' => '30 Hari',
    ),
  ),
  68 => 
  array (
    'id' => 1145,
    'name' => 'Terra',
    'subtitle' => 'Tumbler vacuum flask silinder double wall 304#SUS berfinishing matte',
    'description' => 'Tumbler Terra 500 ml berdesain bodi silinder lurus minimalis berbahan double wall 304#SUS, memberikan area cetak logo keliling (rotary) yang luas.',
    'product_type' => 'single',
    'dimensions' => '18,5 x 7 cm',
    'custom_method' => 'Screen Printing, Laser Engraving, Digital Printing',
    'colors' => 
    array (
      0 => '#DC2626',
      1 => '#111827',
      2 => '#2563EB',
      3 => '#F3F4F6',
      4 => '#6B7280',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Cylinder Vacuum Flask (Double Wall 304#SUS)',
      'Dimensi' => '18,5 x 7 cm',
      'Kapasitas' => '500 ml',
      'Pilihan Warna' => 'Merah, Hitam, Biru, Putih, Abu-abu',
      'Pilihan Cetak Logo' => 'Screen Printing, Laser Engraving, Digital Print',
      'Garansi' => '30 Hari',
    ),
  ),
  69 => 
  array (
    'id' => 1146,
    'name' => 'Titan',
    'subtitle' => 'Smart tumbler vacuum flask 500 ml dengan layar sentuh indikator suhu LED',
    'description' => 'Smart tumbler Titan dilengkapi LED display touch-screen pada tutupnya untuk memantau suhu minuman secara akurat, didukung material double wall 304#SUS.',
    'product_type' => 'single',
    'dimensions' => '23 x 6,5 cm',
    'custom_method' => 'Screen Printing, Laser Engraving',
    'colors' => 
    array (
      0 => '#F3F4F6',
      1 => '#111827',
      2 => '#DC2626',
      3 => '#2563EB',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Smart LED Temperature Tumbler (Double Wall 304#SUS)',
      'Dimensi' => '23 x 6,5 cm',
      'Kapasitas' => '500 ml',
      'Pilihan Warna' => 'Putih, Hitam, Merah, Biru',
      'Pilihan Cetak Logo' => 'Screen Printing, Laser Engraving',
      'Garansi' => '30 Hari',
    ),
  ),
  70 => 
  array (
    'id' => 1147,
    'name' => 'Torch',
    'subtitle' => 'Tumbler gift set 3-in-1 eksklusif dengan 2 cangkir tambahan & hardbox',
    'description' => 'Paket set tumbler Torch 500 ml double wall 304#SUS lengkap dengan 2 cangkir tambahan dan box hadiah eksklusif. Sangat diminati untuk suvenir VIP & hampers.',
    'product_type' => 'single',
    'dimensions' => '24 x 6,5 cm',
    'custom_method' => 'Screen Printing, Laser Engraving',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#2563EB',
      2 => '#6B7280',
      3 => '#16A34A',
      4 => '#D97706',
      5 => '#EC4899',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Tumbler Gift Set 3-in-1 (Double Wall 304#SUS)',
      'Dimensi' => '24 x 6,5 cm',
      'Kapasitas' => '500 ml',
      'Pilihan Warna' => 'Hitam, Biru, Abu-abu, Hijau, Silver+Mocca, Pink',
      'Pilihan Cetak Logo' => 'Screen Printing, Laser Engraving',
      'Garansi' => '30 Hari',
    ),
  ),
  71 => 
  array (
    'id' => 1148,
    'name' => 'Vivo',
    'subtitle' => 'Botol termos bentuk bowling vacuum bottle dengan finishing kayu elegan',
    'description' => 'Botol termos Vivo bergaya bowling pin 500 ml dengan konstruksi inner 304SS dan outer 201SS, tampil unik dengan pilihan motif kayu mewah dan warna solid.',
    'product_type' => 'single',
    'dimensions' => '25,5 x 7,4 x 7,4 cm',
    'custom_method' => 'Screen Printing',
    'colors' => 
    array (
      0 => '#2563EB',
      1 => '#78350F',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Bowling Vacuum Bottle (Inner 304SS + Outer 201SS)',
      'Dimensi' => '25,5 x 7,4 x 7,4 cm',
      'Kapasitas' => '500 ml',
      'Pilihan Warna' => 'Biru, Cokelat Motif Kayu',
      'Pilihan Cetak Logo' => 'Screen Printing',
      'Garansi' => '30 Hari',
    ),
  ),
  72 => 
  array (
    'id' => 1149,
    'name' => 'Buku Agenda Custom & Leather Binder',
    'subtitle' => 'Buku agenda kulit eksekutif dengan pengunci magnet, ring binder, dan opsi smart powerbank',
    'description' => 'Agenda kustom premium dengan cover PU Leather bertekstur elegan dan jahitan rapi. Dilengkapi pilihan pengunci magnetik, slot kartu nama, pen holder, serta opsi isi kertas bergaris, goal planner, atau smart powerbank wireless charging bawaan.',
    'product_type' => 'single',
    'dimensions' => 'A5 (21 x 14,5 cm) & B5',
    'custom_method' => 'Deboss, Foil Emas/Perak, Laser Engraving, Sablon, Digital UV',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#78350F',
      2 => '#1E3A8A',
      3 => '#DC2626',
      4 => '#6B7280',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Buku Agenda Kulit (PU Leather / Ring Binder)',
      'Ukuran Standar' => 'A5 (21 x 14,5 cm) & B5',
      'Isi Kertas' => '100 Lembar (HVS / Bookpaper Bergaris, Planner)',
      'Fitur Unggulan' => 'Pengunci Magnet, Pen Holder, Card Slot, Ring Binder Lepas-Pasang',
      'Pilihan Varian Model' => 'Invent, Verb, Chapter, Petaluxe, Quill, Lexicon, Chargette (Powerbank 8000mAh)',
      'Pilihan Warna Cover' => 'Hitam, Cokelat, Navy, Merah, Abu-abu',
      'Pilihan Cetak Logo' => 'Deboss / Hotprint Foil, Laser Engraving, Sablon, Digital Print UV',
      'Garansi' => '30 Hari',
    ),
  ),
  73 => 
  array (
    'id' => 1150,
    'name' => 'Name Card Holder Metal Leather',
    'subtitle' => 'Kotak kartu nama eksklusif kombinasi metal stainless kokoh dan balutan kulit mewah',
    'description' => 'Tempat kartu nama (business card holder) premium dengan rangka stainless kokoh dan lapisan kulit PU bertekstur. Menjaga kartu nama tetap rapi, bersih, dan berkesan profesional saat networking bisnis.',
    'product_type' => 'single',
    'dimensions' => '9,5 x 6,5 x 1,5 cm',
    'custom_method' => 'Laser Engraving, Screen Printing, Emboss',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#78350F',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Name Card Holder (Stainless Steel + PU Leather)',
      'Dimensi' => '9,5 x 6,5 x 1,5 cm',
      'Kapasitas' => 'Memuat 15 - 20 Kartu Nama Standar',
      'Pilihan Model' => 'Lashine, Lavish, Legacy, Luminous, Luna',
      'Pilihan Warna' => 'Hitam, Cokelat',
      'Pilihan Cetak Logo' => 'Laser Engraving, Screen Printing, Deboss',
      'Garansi' => '30 Hari',
    ),
  ),
  74 => 
  array (
    'id' => 1151,
    'name' => 'Jam Dinding & Jam Meja Promosi',
    'subtitle' => 'Jam dinding dan jam meja kantor bergaransi mesin 1 tahun dengan area dial full custom',
    'description' => 'Koleksi jam dinding dan jam meja promosi dengan mesin Quartz bergaransi 1 tahun. Tersedia beragam material: plastik modern, bodi kayu klasik, balutan kulit, hingga jam meja digital LED multifungsi penholder.',
    'product_type' => 'single',
    'dimensions' => 'Diameter 20 - 36 cm (Dinding) / Ukuran Meja Custom',
    'custom_method' => 'Digital Printing Dial, Screen Printing, Laser Engraving',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#F3F4F6',
      2 => '#9CA3AF',
      3 => '#78350F',
      4 => '#2563EB',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori & Material' => 'Jam Dinding & Jam Meja (Plastik ABS / Kayu / Leather / Metal)',
      'Tipe Mesin' => 'Quartz Movement Presisi (Awet & Senyap)',
      'Varian Jam Dinding' => 'Windsor, Wander, Waltz, Cascade, Timepiece, WarpSeconds (Diameter 20–36 cm)',
      'Varian Jam Meja' => 'Svelte & Richhour (Kulit Penholder), Nature & Camden (Kayu), Cyclock & Multitime (LED)',
      'Pilihan Cetak Logo' => 'Digital Printing Full Color Dial, Sablon Case, Laser Engraving',
      'Garansi Resmi' => '1 Tahun (Garansi Mesin)',
    ),
  ),
  75 => 
  array (
    'id' => 1152,
    'name' => 'Kalender Meja & Kalender Dinding Custom',
    'subtitle' => 'Kalender tahunan promosi cetak full color presisi dengan dudukan hardboard kokoh',
    'description' => 'Kalender meja dan kalender dinding kustom untuk media promosi brand perusahaan sepanjang tahun. Dicetak offset/digital beresolusi tajam di atas kertas Art Carton premium dengan jilid ring spiral kawat anti karat dan tatakan linen tebal.',
    'product_type' => 'single',
    'dimensions' => 'Meja (21 x 15 cm) & Dinding (38 x 53 cm / Custom)',
    'custom_method' => 'Digital Offset Printing Full Color, Laminasi Doff / Glossy, Foil Spot UV',
    'colors' => 
    array (
      0 => '#DC2626',
      1 => '#2563EB',
      2 => '#16A34A',
      3 => '#111827',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori' => 'Kalender Meja & Kalender Dinding Promosi',
      'Material Kertas' => 'Art Carton 210 / 230 / 260 gsm Premium',
      'Penyangga / Dudukan' => 'Hardboard Tebal Lapis Linen / Dupleks Standar',
      'Finishing Jilid' => 'Spiral Kawat Putih/Hitam, Klem Seng (Dinding)',
      'Jumlah Lembar' => '7 Lembar (14 Halaman) / 13 Lembar (26 Halaman)',
      'Fitur Tambahan' => 'Laminasi Doff/Glossy, Spot UV, Poly Emas/Silver pada Logo',
      'Garansi' => 'Garansi Kerapian Cetak & Presisi Jilid',
    ),
  ),
  76 => 
  array (
    'id' => 1153,
    'name' => 'Eco Notes & Recycled Notebook Custom',
    'subtitle' => 'Buku catatan daur ulang ramah lingkungan lengkap dengan pulpen eco dan memo sticky notes',
    'description' => 'Buku catatan ramah lingkungan berbahan kertas daur ulang (recycled paper) berkonsep go green. Dilengkapi set sticky notes warna-warni, bookmark penanda halaman, pulpen ramah lingkungan, dan jilid spiral praktis.',
    'product_type' => 'single',
    'dimensions' => '14 x 18 cm / 13 x 18 cm',
    'custom_method' => 'Screen Printing (Sablon), Digital Printing UV',
    'colors' => 
    array (
      0 => '#D97706',
      1 => '#2563EB',
      2 => '#16A34A',
      3 => '#DC2626',
      4 => '#111827',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori' => 'Eco Friendly Notebook (Buku Catatan Daur Ulang)',
      'Material Cover' => 'Hard Kraft Paper Daur Ulang Ramah Lingkungan',
      'Dimensi Standar' => '14 x 18 cm (A5 Compact)',
      'Kelengkapan Set' => 'Memo Pad Bergaris, Colorful Sticky Notes, Pulpen Eco Paper',
      'Varian Model' => 'Verde, Bions, Recyclerite, Pages, Essence, Econs, Bloom, Leaf, Sustaines',
      'Pilihan Cetak Logo' => 'Screen Printing (Sablon) 1-3 Warna, Digital UV Print',
      'Garansi' => '30 Hari',
    ),
  ),
  77 => 
  array (
    'id' => 1154,
    'name' => 'Tali Lanyard ID Card Custom',
    'subtitle' => 'Tali lanyard ID card printing sublimasi full color bahan tissue halus berstandar korporat',
    'description' => 'Tali gantungan ID card kustom berbahan tissue polyester premium yang lembut dan nyaman di leher tanpa menimbulkan iritasi. Dicetak menggunakan teknologi sublimasi full color tajam dan tahan luntur, dilengkapi kait lobster metalik dan stopper pengaman.',
    'product_type' => 'single',
    'dimensions' => 'Lebar 1,5 cm & 2,0 cm | Panjang 90 cm',
    'custom_method' => 'Digital Printing Sublimasi (Full Color 2 Sisi), Sablon',
    'colors' => 
    array (
      0 => '#2563EB',
      1 => '#DC2626',
      2 => '#111827',
      3 => '#16A34A',
      4 => '#D97706',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori' => 'Lanyard & ID Card Accessories',
      'Pilihan Lebar' => '1,5 cm (15 mm) & 2,0 cm (20 mm)',
      'Panjang Tali' => '90 cm (Keliling Standar Kalung)',
      'Material Tali' => 'Tissue Halus Lembut (High Grade Polyester)',
      'Aksesoris Pengait' => 'Kait Logam Putar (Lobster Clasp), Stopper Sambungan Plastik, Tali HP',
      'Pilihan Cetak Logo' => 'Printing Sublimasi Full Color 2 Sisi (Hasil Tajam & Anti Pudar)',
      'Garansi' => '30 Hari',
    ),
  ),
  78 => 
  array (
    'id' => 1155,
    'name' => 'Mouse Pad Promosi Custom',
    'subtitle' => 'Mouse pad custom gaming & office bertekstur speed halus dengan alas karet anti selip',
    'description' => 'Mouse pad kustom dengan permukaan kain microfiber lembut yang responsif untuk berbagai tipe sensor mouse optik/laser. Dilengkapi dasar karet alam anti-slip (anti geser) dan opsi jahitan pinggir tepi anti-fray.',
    'product_type' => 'single',
    'dimensions' => '22 x 18 cm & 25 x 20 cm',
    'custom_method' => 'Digital Sublimation Full Color',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#2563EB',
      2 => '#DC2626',
      3 => '#6B7280',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori' => 'Computer Accessories (Custom Mouse Pad)',
      'Material Permukaan' => 'Speed Silk Cloth Microfiber (Halus & Responsif)',
      'Material Dasar' => 'Natural Rubber Base Anti-Slip (Tidak Bergeser)',
      'Ketebalan' => '2 mm - 3 mm',
      'Dimensi Standar' => '22 x 18 cm & 25 x 20 cm',
      'Pilihan Cetak Logo' => 'Full Color Sublimation Printing Seluruh Permukaan',
      'Garansi' => '30 Hari',
    ),
  ),
  79 => 
  array (
    'id' => 1156,
    'name' => 'Pulpen Promosi Pinnacle & Metal Pen',
    'subtitle' => 'Pulpen promosi plastik dan pulpen metal mewah dengan tinta lancar siap cetak logo',
    'description' => 'Pilihan pulpen promosi terlaris mulai dari model plastik ringan warna-warni untuk suvenir massal seminar kit, hingga pulpen metal twist-action mewah beraksen emas/perak untuk cinderamata eksekutif. Menggunakan mata pena bola presisi dengan tinta anti macet.',
    'product_type' => 'single',
    'dimensions' => 'Panjang 13,5 cm - 14,5 cm',
    'custom_method' => 'Sablon, Laser Engraving (Metal), Pad Printing, Digital UV',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#F3F4F6',
      2 => '#9CA3AF',
      3 => '#2563EB',
      4 => '#DC2626',
      5 => '#16A34A',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori' => 'Promotional Pens (Pulpen Promosi)',
      'Varian Plastik Terfavorit' => 'Pinnacle, Profile, Paragon, Precision, Polar, Propen (Sanitizer)',
      'Varian Metal Eksekutif' => 'Luxora, Twiluxe, Clipper, Purvey, Prive, Penthouse (Twist Action)',
      'Material Bodi' => 'ABS Plastic Food Grade / Metal Aluminium Luxury / Kayu Alami',
      'Warna Tinta' => 'Hitam / Biru (Mata Pena 0.5 mm - 0.7 mm Gel/Ballpoint)',
      'Pilihan Cetak Logo' => 'Pad Printing, Sablon Rotary, Laser Engraving Grafir Logam, Digital UV',
      'Garansi' => '30 Hari',
    ),
  ),
  80 => 
  array (
    'id' => 1157,
    'name' => 'Pin Button & Gantungan Kunci Promosi',
    'subtitle' => 'Pin peniti, pin pembuka botol magnetik, dan gantungan kunci cermin custom aneka ukuran',
    'description' => 'Pin bros peniti dan gantungan kunci promosi multifungsi (tersedia varian gantungan kunci biasa, cermin saku, pembuka tutup botol, hingga magnet kulkas). Dicetak digital tajam berlapis laminasi pelindung anti air dan anti gores.',
    'product_type' => 'single',
    'dimensions' => 'Diameter 44 mm & 58 mm (Tersedia 25 - 90 mm)',
    'custom_method' => 'Digital Printing Full Color + Laminasi',
    'colors' => 
    array (
      0 => '#DC2626',
      1 => '#2563EB',
      2 => '#EAB308',
      3 => '#111827',
      4 => '#F3F4F6',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori' => 'Pin Button & Merchandise Souvenir',
      'Pilihan Ukuran Diameter' => '44 mm & 58 mm (Ukuran Terpopuler), 25 mm, 32 mm, 75 mm, 90 mm',
      'Pilihan Fungsi Belakang' => 'Peniti Bros, Gantungan Kunci Cermin (Mirror), Pembuka Botol Magnetik',
      'Finishing Laminasi' => 'Glossy Mengkilap, Doff Matte Elegan, Canvas Bertekstur, Glitter Kilau',
      'Material Bodi' => 'Tinplate Logam Kokoh + Plastik Pelindung',
      'Pilihan Cetak Logo' => 'Digital Printing High Resolution Full Color',
      'Garansi' => '30 Hari',
    ),
  ),
  81 => 
  array (
    'id' => 1158,
    'name' => 'Plakat Akrilik & Kayu Penghargaan',
    'subtitle' => 'Plakat cinderamata akrilik potong laser presisi dan plakat kayu ukir penghargaan',
    'description' => 'Plakat penghargaan dan kenang-kenangan cinderamata eksklusif untuk acara wisuda, seminar, kunjungan kerja, MoU kerjasama, dan apresiasi purnatugas. Menggunakan material akrilik bening tebal atau kayu pilihan yang dipotong presisi dengan mesin laser cutting.',
    'product_type' => 'single',
    'dimensions' => '15 x 20 cm & 20 x 25 cm (Sesuai Desain)',
    'custom_method' => 'Laser Cutting & Engraving, UV Flatbed Printing, Plat Logam',
    'colors' => 
    array (
      0 => '#F3F4F6',
      1 => '#78350F',
      2 => '#111827',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori' => 'Plakat & Cinderamata Penghargaan',
      'Material Pilihan' => 'Akrilik Bening High Grade (5mm–20mm), Kayu Solid Mahoni/Jati, Kristal',
      'Ukuran Standar' => '15 x 20 cm, 20 x 25 cm, atau Custom Kontur Laser Sesuai Logo',
      'Kemasan Khusus' => 'Termasuk Kotak Bludru Eksklusif (Hardbox Velvet)',
      'Metode Pembuatan' => 'Laser Cutting Presisi, UV Flatbed Direct Print, Grafir Engraving',
      'Garansi' => 'Garansi Bebas Gores & Presisi Laser',
    ),
  ),
  82 => 
  array (
    'id' => 1159,
    'name' => 'Seminar Set Konferensi',
    'subtitle' => 'Paket seminar kit konferensi lengkap dengan totebag kanvas, agenda kulit A5, dan tumbler',
    'description' => 'Set perlengkapan seminar konferensi berstandar profesional untuk mendukung kelancaran acara dan memberikan cinderamata berkesan bagi seluruh peserta.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Totebag Kanvas Tebal 30x40 cm',
      1 => 'Buku Agenda Kulit PU A5',
      2 => 'Tumbler Minuman Insert Paper',
      3 => 'Tali Lanyard ID Card + Plastik Nametag',
      4 => 'Pulpen Promosi KHI 501',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Paket Seminar Kit',
      'Minimum Order' => '50 Paket',
      'Pilihan Cetak Logo' => 'Sablon Totebag, Cetak Digital Lanyard & Insert Paper',
      'Waktu Pengerjaan' => '5 - 7 Hari Kerja',
    ),
  ),
  83 => 
  array (
    'id' => 1160,
    'name' => 'Seminar Kit - Paket Ekonomis 1',
    'subtitle' => 'Paket seminar kit hemat 3-in-1 dengan tas spunbond, notes A6, dan pulpen promosi',
    'description' => 'Paket seminar kit ekonomis pilihan praktis untuk acara seminar, pelatihan mahasiswa, dan workshop dengan anggaran efisien. Setiap item sudah termasuk kustomisasi sablon logo penyelenggara acara.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Tas Spunbond Oval (Ukuran 25 x 35 cm)',
      1 => 'Buku Notes A6 Jilid Lem (25 Lembar Kertas Polos)',
      2 => 'Pulpen Promosi KHI 501 Custom Logo',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Seminar Kit Package (Paket Ekonomis 1)',
      'Kemasan Utama' => 'Spunbond Bag Oval 25 x 35 cm (Ramah Lingkungan)',
      'Buku Catatan' => 'Notes A6 Perfect Binding (25 Lembar HVS)',
      'Alat Tulis' => 'Pulpen KHI 501 Tinta Hitam / Biru Lancar',
      'Minimum Order' => '50 Paket',
      'Pilihan Cetak Logo' => 'Sablon 1 Warna pada Tas, Cover Notes, dan Pulpen',
      'Waktu Pengerjaan' => '3 - 7 Hari Kerja',
    ),
  ),
  84 => 
  array (
    'id' => 1161,
    'name' => 'Seminar Kit - Paket Ekonomis 2',
    'subtitle' => 'Paket seminar kit 4-in-1 lengkap dengan tas spunbond besar, notes A5, pulpen, dan pin bros',
    'description' => 'Paket seminar kit komplit berukuran A5 yang pas untuk seminar nasional, simposium, dan diklat instansi. Dilengkapi tas spunbond jinjing lega dan pin button tanda peserta.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Tas Spunbond Oval (Ukuran 30 x 40 cm)',
      1 => 'Buku Notes A5 Jilid Lem (25 Lembar Kertas Polos)',
      2 => 'Pulpen Promosi KHI 501 Custom Logo',
      3 => 'Pin Button Bros Ukuran Diameter 44 mm',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Seminar Kit Package (Paket Ekonomis 2)',
      'Kemasan Utama' => 'Spunbond Bag Oval 30 x 40 cm',
      'Buku Catatan' => 'Notes A5 Perfect Binding (25 Lembar HVS)',
      'Alat Tulis' => 'Pulpen KHI 501 Custom Cetak Logo',
      'Merchandise Tambahan' => 'Pin Button 44 mm Laminasi Glossy/Doff',
      'Minimum Order' => '50 Paket',
      'Pilihan Cetak Logo' => 'Sablon pada Tas & Notes, Digital Print pada Pin',
      'Waktu Pengerjaan' => '3 - 7 Hari Kerja',
    ),
  ),
  85 => 
  array (
    'id' => 1162,
    'name' => 'Seminar Kit - Paket Ekonomis 3',
    'subtitle' => 'Paket seminar kit 5-in-1 bernilai tinggi lengkap dengan mug keramik custom dan notes tebal',
    'description' => 'Kombinasi seminar kit fungsional yang memberikan souvenir berkesan bagi peserta dengan tambahan mug keramik cantik siap pakai di rumah atau meja kantor.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Tas Spunbond Oval (Ukuran 30 x 40 cm)',
      1 => 'Mug Keramik Standar SNI Custom Logo Full Color',
      2 => 'Buku Notes A6 Tebal (50 Lembar Kertas Polos)',
      3 => 'Pulpen Promosi KHI 501 Custom Logo',
      4 => 'Pin Button Bros Ukuran Diameter 44 mm',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Seminar Kit Package (Paket Ekonomis 3)',
      'Kemasan Utama' => 'Spunbond Bag Oval 30 x 40 cm',
      'Souvenir Spesial' => 'Mug Keramik Putih Food Grade (Cetak Sublim Full Color)',
      'Buku Catatan' => 'Notes A6 Perfect Binding Tebal (50 Lembar)',
      'Alat Tulis & Pin' => 'Pulpen KHI 501 + Pin Button Bros 44 mm',
      'Minimum Order' => '50 Paket',
      'Pilihan Cetak Logo' => 'Sublimasi Full Color pada Mug, Sablon pada Tas & Notes',
      'Waktu Pengerjaan' => '5 - 7 Hari Kerja',
    ),
  ),
  86 => 
  array (
    'id' => 1163,
    'name' => 'Seminar Kit - Paket Ekonomis 4',
    'subtitle' => 'Paket seminar kit 6-in-1 lengkap dengan tas lipat samping, notes spiral, name tag, dan mug',
    'description' => 'Paket seminar kit terlengkap di kelas ekonomis dengan tas spunbond model kotak berperekat (lipat bawah/samping) yang kokoh, name tag tali ID card, dan notes jilid ring spiral praktis.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Tas Spunbond Kotak Box Lipat (30 x 40 x 10 cm)',
      1 => 'Mug Keramik Custom Logo Full Color',
      2 => 'Buku Notes A5 Jilid Ring Spiral Kawat (25 Lembar)',
      3 => 'Name Tag Gantung Peserta + Tali',
      4 => 'Pulpen Promosi KHI 501 Custom Logo',
      5 => 'Pin Button Bros Ukuran Diameter 44 mm',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Seminar Kit Package (Paket Ekonomis 4)',
      'Kemasan Utama' => 'Spunbond Square Box 30 x 40 x 10 cm (Kapasitas Besar)',
      'Identitas Peserta' => 'Name Tag ID Card + Tali Kalung',
      'Souvenir & Catatan' => 'Mug Keramik Sublimasi + Notes A5 Wire Binding',
      'Alat Tulis & Pin' => 'Pulpen KHI 501 + Pin Button Bros 44 mm',
      'Minimum Order' => '50 Paket',
      'Pilihan Cetak Logo' => 'Sablon & Digital Full Color Printing',
      'Waktu Pengerjaan' => '5 - 7 Hari Kerja',
    ),
  ),
  87 => 
  array (
    'id' => 1164,
    'name' => 'Seminar Kit - Paket Reguler 1',
    'subtitle' => 'Paket seminar kit reguler dengan totebag blacu alami premium, mug keramik, dan gantungan kunci',
    'description' => 'Pilihan paket seminar kit reguler bernuansa eco-friendly yang elegan. Menggunakan tas jinjing totebag kain blacu katun alami tebal dan gantungan kunci pin multifungsi.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Totebag Kain Blacu Katun Persegi (30 x 40 cm)',
      1 => 'Mug Keramik Custom Logo Full Color',
      2 => 'Buku Notes A5 Jilid Ring Spiral Kawat (25 Lembar)',
      3 => 'Name Tag ID Card Peserta + Tali Lanyard',
      4 => 'Pulpen Promosi KHI 501 Custom Logo',
      5 => 'Gantungan Kunci Pin (Key Chain Pin 44 mm)',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Seminar Kit Package (Paket Reguler 1)',
      'Kemasan Utama' => 'Totebag Blacu 30 x 40 cm (Bahan Katun Alami Ramah Lingkungan)',
      'Identitas Peserta' => 'Name Tag ID Card + Tali',
      'Souvenir & Catatan' => 'Mug Keramik Sublimasi + Notes A5 Jilid Kawat',
      'Alat Tulis & Aksesoris' => 'Pulpen KHI 501 + Gantungan Kunci Pin 44 mm',
      'Minimum Order' => '50 Paket',
      'Pilihan Cetak Logo' => 'Sablon Presisi pada Totebag, Cetak Full Color pada Mug & Pin',
      'Waktu Pengerjaan' => '5 - 7 Hari Kerja',
    ),
  ),
  88 => 
  array (
    'id' => 1165,
    'name' => 'Seminar Kit - Paket Reguler 2',
    'subtitle' => 'Paket seminar kit reguler lengkap dengan flashdisk kartu 8GB, totebag blacu, dan mug',
    'description' => 'Paket seminar kit modern yang menyertakan media penyimpanan Flashdisk Kartu 8GB bergaransi lifetime, memudahkan pembagian materi presentasi seminar kepada seluruh peserta secara profesional.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Totebag Kain Blacu Katun Persegi (30 x 40 cm)',
      1 => 'Flashdisk Kartu PVC CRD-1 8GB (Garansi Lifetime)',
      2 => 'Mug Keramik Custom Logo Full Color',
      3 => 'Buku Notes A6 Tebal Jilid Lem (50 Lembar)',
      4 => 'Name Tag ID Card Peserta + Tali',
      5 => 'Pulpen Promosi KHI 501 Custom Logo',
      6 => 'Gantungan Kunci Pin 44 mm',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Seminar Kit Package (Paket Reguler 2)',
      'Gadget Penyimpanan' => 'Flashdisk Kartu CRD-1 8GB Real Capacity (Full Print 2 Sisi)',
      'Kemasan Utama' => 'Totebag Blacu Persegi 30 x 40 cm',
      'Souvenir & Catatan' => 'Mug Keramik Custom + Notes A6 (50 Lembar)',
      'Alat Tulis & Aksesoris' => 'Pulpen KHI 501 + Name Tag ID Card + Gantungan Kunci Pin',
      'Minimum Order' => '50 Paket',
      'Garansi Flashdisk' => 'Lifetime Warranty (Seumur Hidup)',
      'Waktu Pengerjaan' => '5 - 10 Hari Kerja',
    ),
  ),
  89 => 
  array (
    'id' => 1166,
    'name' => 'Seminar Kit - Paket Reguler 3',
    'subtitle' => 'Paket seminar kit eksekutif dengan totebag kanvas premium, agenda kulit A5, dan tumbler insert paper',
    'description' => 'Paket seminar kit berkelas profesional dengan totebag bahan kanvas tebal, buku agenda bersampul kulit eksklusif A5, dan tumbler minuman praktis insert paper yang dapat dikustomisasi desain penuh.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Totebag Bahan Kanvas Katun Tebal Premium (30 x 40 cm)',
      1 => 'Buku Agenda Kulit Eksklusif A5 (Cover PU Leather)',
      2 => 'Tumbler Minuman Insert Paper C0-320 Custom Desain',
      3 => 'Name Tag ID Card Peserta + Tali',
      4 => 'Pulpen Promosi KHI 501 Custom Logo',
      5 => 'Gantungan Kunci Pin 44 mm',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Seminar Kit Package (Paket Reguler 3)',
      'Kemasan Utama' => 'Canvas Totebag 30 x 40 cm (Bahan Kanvas Tebal Kuat)',
      'Agenda Eksekutif' => 'Buku Agenda Cover Kulit PU Leather A5',
      'Botol Minuman' => 'Tumbler Insert Paper C0-320 (Full Color Insert Paper)',
      'Alat Tulis & Aksesoris' => 'Pulpen KHI 501 + Name Tag + Gantungan Kunci Pin',
      'Minimum Order' => '50 Paket',
      'Pilihan Cetak Logo' => 'Bordir/Sablon Totebag, Deboss/Poli Agenda, Digital Print Tumbler',
      'Waktu Pengerjaan' => '7 - 10 Hari Kerja',
    ),
  ),
  90 => 
  array (
    'id' => 1167,
    'name' => 'Seminar Kit - Paket Reguler 4',
    'subtitle' => 'Paket seminar kit VIP 7-in-1 dengan totebag kanvas, agenda kulit, tumbler, dan flashdisk metal OTG tinbox',
    'description' => 'Paket seminar kit termewah untuk konferensi tingkat tinggi, simposium internasional, dan pelatihan VIP. Dilengkapi Flashdisk Metal OTG 8GB dengan kotak tinbox eksklusif yang digrafir laser permanen.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Totebag Bahan Kanvas Katun Tebal Premium (30 x 40 cm)',
      1 => 'Flashdisk Metal OTG 8GB + Kotak Metal Tinbox (Grafir Laser)',
      2 => 'Buku Agenda Kulit Eksklusif A5 (Cover PU Leather)',
      3 => 'Tumbler Minuman Insert Paper C0-320 Custom Desain',
      4 => 'Name Tag ID Card Peserta + Tali Lanyard',
      5 => 'Pulpen Promosi KHI 501 Custom Logo',
      6 => 'Gantungan Kunci Pin 44 mm',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Seminar Kit Package (Paket Reguler 4 VIP)',
      'Gadget Premium' => 'Flashdisk Metal OTG 8GB + Metal Tin Box (Laser Engraving)',
      'Kemasan Utama' => 'Canvas Totebag 30 x 40 cm (Kain Kanvas Premium)',
      'Agenda & Drinkware' => 'Agenda Kulit PU A5 + Tumbler Insert Paper C0-320',
      'Alat Tulis & Aksesoris' => 'Pulpen KHI 501 + Name Tag + Gantungan Kunci Pin',
      'Minimum Order' => '50 Paket',
      'Garansi Flashdisk' => 'Lifetime Warranty',
      'Waktu Pengerjaan' => '7 - 10 Hari Kerja',
    ),
  ),
  91 => 
  array (
    'id' => 1168,
    'name' => 'Training Set Diklat Instansi',
    'subtitle' => 'Paket suvenir pelatihan dan diklat instansi dengan tas daypack, modul binder, dan tumbler',
    'description' => 'Paket cinderamata pelatihan kerja dan diklat dinas/instansi yang mempermudah peserta dalam menyimpan materi diklat dan perlengkapan harian.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Tas Ransel Daypack / Tas Jinjing Diklat',
      1 => 'Buku Agenda Ring Binder A5',
      2 => 'Tumbler Minuman Sporty 600 ml',
      3 => 'ID Card Peserta + Tali Lanyard',
      4 => 'Pulpen Promosi Custom',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Paket Training & Diklat',
      'Minimum Order' => '50 Paket',
      'Pilihan Cetak Logo' => 'Bordir Komputer Tas & Sablon Perlengkapan',
      'Waktu Pengerjaan' => '5 - 7 Hari Kerja',
    ),
  ),
  92 => 
  array (
    'id' => 1169,
    'name' => 'Flashdisk Custom Promosi',
    'subtitle' => 'Flashdisk promosi custom bergaransi lifetime dengan ratusan pilihan desain eksklusif',
    'description' => 'Pusat produksi flashdisk custom terlengkap untuk suvenir seminar, promosi korporat, dan corporate gift. Menggunakan chip grade A original dengan jaminan garansi seumur hidup (Lifetime Warranty) dan hasil cetak logo presisi beresolusi tinggi.',
    'product_type' => 'single',
    'dimensions' => 'Custom Sesuai Varian Model',
    'custom_method' => 'Digital Printing (Full Color), Laser Engraving, Screen Printing, Leather Deboss',
    'colors' => 
    array (
      0 => '#111827',
      1 => '#F3F4F6',
      2 => '#9CA3AF',
      3 => '#78350F',
      4 => '#DC2626',
    ),
    'included_items' => NULL,
    'specifications' => 
    array (
      'Kategori' => 'Flashdisk Promosi Custom',
      'Pilihan Varian Desain' => 'Kartu PVC, Metal Swivel, Kulit Eksklusif, Kayu Alami, Pulpen, Rubber 2D/3D, OTG, Crystal LED',
      'Pilihan Kapasitas' => '4 GB, 8 GB, 16 GB, 32 GB, 64 GB',
      'Kualitas Chip' => 'Grade A Real Capacity',
      'Pilihan Cetak Logo' => 'Digital Printing (Full Color), Laser Engraving, Screen Printing, Leather Deboss',
      'Garansi' => 'Lifetime Warranty (Seumur Hidup)',
    ),
  ),
  93 => 
  array (
    'id' => 1170,
    'name' => 'Giftset Eksklusif Korporat',
    'subtitle' => 'Paket cinderamata korporat eksklusif dalam kotak hardbox magnetik berbusa presisi',
    'description' => 'Gift set eksklusif berisi tumbler vacuum stainless, buku agenda kulit, dan pulpen logam grafir yang dikemas mewah untuk relasi bisnis perusahaan.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Tumbler Vacuum Flask Stainless 500 ml',
      1 => 'Buku Agenda PU Leather A5',
      2 => 'Pulpen Metal Luxury Twist',
      3 => 'Hardbox Magnetik Eksklusif',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Corporate Gift Set',
      'Minimum Order' => '50 Paket',
      'Pilihan Cetak Logo' => 'Laser Engraving & Hotprint Foil',
      'Waktu Pengerjaan' => '5 - 7 Hari Kerja',
    ),
  ),
  94 => 
  array (
    'id' => 1171,
    'name' => 'Hampers Souvenir Eksklusif',
    'subtitle' => 'Paket hampers bingkisan hadiah perusahaan untuk momen apresiasi hari raya dan akhir tahun',
    'description' => 'Hampers cinderamata istimewa untuk apresiasi tahunan dan hari raya keagamaan dengan kemasan hardbox jumbo berpita satin mewah.',
    'product_type' => 'package',
    'dimensions' => NULL,
    'custom_method' => NULL,
    'colors' => NULL,
    'included_items' => 
    array (
      0 => 'Tumbler Stainless Steel 500 ml',
      1 => 'Set Cangkir Keramik',
      2 => 'Buku Catatan Eksklusif',
      3 => 'Hardbox Hampers Jumbo + Pita Satin',
    ),
    'specifications' => 
    array (
      'Kategori' => 'Hampers Eksklusif',
      'Minimum Order' => '30 Paket',
      'Pilihan Cetak Logo' => 'Laser Engraving & Sablon/Foil Box',
      'Waktu Pengerjaan' => '7 - 10 Hari Kerja',
    ),
  ),
);

        foreach ($items as $item) {
            $id = $item['id'];
            unset($item['id']);
            Product::where('id', $id)->update($item);
        }
    }
}
