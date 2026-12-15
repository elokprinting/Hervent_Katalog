<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <!-- Google Tag Manager / Google Tag -->
  <script>
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({ event: 'flashdisk_landing_view' });
    (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','GTM-PG99TCB8');
  </script>
  <!-- End Google Tag Manager / Google Tag -->
  <title>Flashdisk Custom untuk Corporate Gift | USAHA SOLUSI BANGSA INDONESIA</title>
  <meta name="description" content="Flashdisk custom dengan logo perusahaan untuk corporate gift, souvenir kantor, event, dan apresiasi klien. Konsultasikan model, kapasitas, dan branding bersama USAHA SOLUSI BANGSA INDONESIA.">
  <meta name="theme-color" content="#B81A1F">
  <link rel="canonical" href="{{ route('landing.flashdisk') }}">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="id_ID">
  <meta property="og:title" content="Flashdisk Custom untuk Corporate Gift | USAHA SOLUSI BANGSA INDONESIA">
  <meta property="og:description" content="Flashdisk custom yang membawa identitas brand perusahaan Anda ke setiap meja kerja dan aktivitas bisnis.">
  @vite(['resources/css/landing.css', 'resources/js/app.js'])
  <link rel="icon" type="image/png" href="{{ asset('images/Icon Logo.png') }}">
  <script type="application/ld+json"><?php echo json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'Product',
    'name' => 'Flashdisk Custom Corporate Gift',
    'brand' => ['@type' => 'Brand', 'name' => 'USAHA SOLUSI BANGSA INDONESIA'],
    'description' => 'Flashdisk custom dengan logo perusahaan untuk corporate gift, souvenir kantor, dan merchandise perusahaan.',
    'manufacturer' => ['@type' => 'Organization', 'name' => 'CV. USAHA SOLUSI BANGSA INDONESIA'],
  ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
</head>
<body class="seminar-kit-page flashdisk-page">
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PG99TCB8" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
  @php
    $whatsapp = 'https://wa.me/62811367905?text='.urlencode('[FD] Halo USAHA SOLUSI BANGSA INDONESIA, saya ingin konsultasi flashdisk custom untuk corporate gift perusahaan saya.');
    $googleMaps = 'https://maps.app.goo.gl/u8hkuc9RgapZTaak8';
    $logos = glob(public_path('images/Logo Client Hervent/*.png')) ?: [];
    sort($logos, SORT_NATURAL | SORT_FLAG_CASE);
    $logoRows = array_chunk($logos, (int) ceil(count($logos) / 2));

    $flashdiskFiles = glob(public_path('images/products/Flashdisk/*')) ?: [];
    $flashdiskFiles = array_values(array_filter($flashdiskFiles, fn ($path) => is_file($path) && preg_match('/\.(?:jpe?g|png|webp)$/i', $path)));
    sort($flashdiskFiles, SORT_NATURAL | SORT_FLAG_CASE);
    $flashdiskByName = [];
    foreach ($flashdiskFiles as $path) {
      $flashdiskByName[basename($path)] = $path;
    }

    $featuredFlashdisks = [
      [
        'image' => $flashdiskByName['photo_2026-10-15_10-23-10.jpg'] ?? 'images/products/Flashdisk/photo_2026-10-15_10-23-10.jpg',
        'title' => 'Flashdisk Kartu Custom (ID Card)',
        'tag' => 'Flashdisk Kartu',
        'description' => 'Bentuk ramping seukuran kartu ATM/ID Card dengan cetak UV full colour 2 sisi yang presisi. Sangat praktis disimpan di dompet.',
      ],
      [
        'image' => $flashdiskByName['photo_2026-10-15_10-23-55.jpg'] ?? 'images/products/Flashdisk/photo_2026-10-15_10-23-55.jpg',
        'title' => 'Flashdisk Putar (Swivel USB)',
        'tag' => 'Flashdisk Putar',
        'description' => 'Model klasik terpopuler dengan pelindung putar 360° berbahan metal. Pilihan warna bodi beragam dengan opsi sablon atau grafir laser.',
      ],
      [
        'image' => $flashdiskByName['photo_2026-10-15_10-24-00.jpg'] ?? 'images/products/Flashdisk/photo_2026-10-15_10-24-00.jpg',
        'title' => 'Flashdisk Kayu Natural & Tinbox',
        'tag' => 'Flashdisk Kayu',
        'description' => 'Sentuhan material kayu ramah lingkungan dengan ukiran grafir logo presisi, dikemas dalam tinbox metal berbusa eksklusif.',
      ],
      [
        'image' => $flashdiskByName['photo_2026-10-15_10-23-41.jpg'] ?? 'images/products/Flashdisk/photo_2026-10-15_10-23-41.jpg',
        'title' => 'Flashdisk Pulpen Metal Multifungsi',
        'tag' => 'Flashdisk Pulpen',
        'description' => 'Kombinasi pulpen eksekutif dan USB flash drive dalam bodi metal elegan. Sangat cocok untuk souvenir rapat direksi & seminar kit.',
      ],
      [
        'image' => $flashdiskByName['photo_2026-10-15_10-23-53.jpg'] ?? 'images/products/Flashdisk/photo_2026-10-15_10-23-53.jpg',
        'title' => 'Flashdisk Kulit Gantungan Kunci',
        'tag' => 'Flashdisk Kulit',
        'description' => 'Balutan kulit sintetis premium dengan kancing pengaman dan gantungan kunci metal. Menghadirkan kesan berkelas dan personal.',
      ],
      [
        'image' => $flashdiskByName['photo_2026-10-15_10-23-21.jpg'] ?? 'images/products/Flashdisk/photo_2026-10-15_10-23-21.jpg',
        'title' => 'Flashdisk Karet Custom 3D (Rubber)',
        'tag' => 'Custom Rubber',
        'description' => 'Dapat dicetak molding custom 2D/3D mengikuti bentuk maskot, alat berat, atau logo unik perusahaan berbahan karet PVC elastis & awet.',
      ],
      [
        'image' => $flashdiskByName['photo_2026-10-15_10-23-57.jpg'] ?? 'images/products/Flashdisk/photo_2026-10-15_10-23-57.jpg',
        'title' => 'Flashdisk Logam Karabiner Anti-Air',
        'tag' => 'Flashdisk Logam',
        'description' => 'Bodi metal kokoh tahan benturan dengan klip karabiner praktis untuk dikaitkan ke tas, lanyard ID card, atau gantungan kunci kantor.',
      ],
      [
        'image' => $flashdiskByName['photo_2026-10-15_10-24-08.jpg'] ?? 'images/products/Flashdisk/photo_2026-10-15_10-24-08.jpg',
        'title' => 'Flashdisk Kayu OTG Dual Port (Type-C)',
        'tag' => 'Flashdisk OTG',
        'description' => 'Mendukung koneksi ganda USB dan Type-C untuk smartphone & laptop sekaligus. Hadir dengan kotak kemasan kulit premium berlogo.',
      ],
    ];

    $duplicateNames = [
      'photo_2026-10-15_10-23-31.jpg', // Duplikat identik dari photo_2026-10-15_10-23-16.jpg
    ];

    $galleryFlashdisks = array_values(array_filter($flashdiskFiles, function ($path) use ($duplicateNames) {
      return !in_array(basename($path), $duplicateNames, true);
    }));
  @endphp

  <a class="cg-skip" href="#konten">Lewati ke konten</a>
  <header class="cg-nav" aria-label="Navigasi landing page">
    <div class="wrap cg-nav-in">
      <a class="cg-logo" href="{{ url('/') }}" aria-label="USAHA SOLUSI BANGSA INDONESIA"><img src="{{ asset('images/Logo Landscape.png') }}" alt="USAHA SOLUSI BANGSA INDONESIA"></a>
      <a class="btn b-red cg-nav-cta" href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer">Konsultasi Gratis</a>
    </div>
  </header>

  <main id="konten">
    <section class="hero on-red sk-hero">
      <div class="wrap hero-in">
        <div class="sk-hero-copy">
          <span class="trust"><span class="dot"></span> Vendor Corporate Gift Sejak 2015 · 10000+ Customer Perusahaan</span>
          <h1 class="h1">Flashdisk Custom yang Membuat <span class="hl">Brand Anda Selalu Diingat</span></h1>
          <p class="lede">Bukan sekadar tempat menyimpan data. Flashdisk custom USAHA SOLUSI BANGSA INDONESIA menjadi corporate gift yang berguna, terasa personal, dan membawa identitas perusahaan Anda ke setiap aktivitas kerja.</p>
          <div class="hero-cta">
            <a href="{{ $whatsapp }}" class="btn b-red" target="_blank" rel="noopener noreferrer">
              <i data-lucide="whatsapp" class="wa-consult-icon" aria-hidden="true"></i>
              Konsultasi Gratis
            </a>
            <a href="#produk-flashdisk" class="btn b-line">Lihat Pilihan Flashdisk</a>
          </div>
          <ul class="hero-mini" aria-label="Keunggulan USAHA SOLUSI BANGSA INDONESIA">
            <li><b>Sejak 2015</b>11 tahun berpengalaman</li>
            <li><b>10000+</b>Customer perusahaan</li>
            <li><b>Custom</b>Logo dan kemasan</li>
            <li><b>PPN</b>Faktur pajak tersedia</li>
          </ul>
        </div>
      </div>
    </section>

    <section class="wall sk-proof" aria-label="Klien USAHA SOLUSI BANGSA INDONESIA">
      <p>Dipercaya 10000+ customer perusahaan, BUMN, dan instansi pemerintah</p>
      @foreach($logoRows as $rowIndex => $row)
        <div class="rail {{ $rowIndex === 0 ? 'a' : 'b' }}" aria-hidden="true">
          @foreach(array_merge($row, $row) as $logo)
            <span class="slot"><img src="{{ asset('images/Logo Client Hervent/' . rawurlencode(basename($logo))) }}" alt=""></span>
          @endforeach
        </div>
      @endforeach
    </section>

    <section class="s sk-packages" id="pilihflashdisk"><span id="produk-flashdisk"></span>
      <div class="wrap">
        <div class="center sk-heading">
          <p class="eyebrow">Pilihan produk</p>
          <h2 class="h2">Pilih Flashdisk Custom Sesuai <span class="hl">Kebutuhan Brand Anda</span></h2>
          <p class="lede">Gunakan pilihan berikut sebagai referensi awal. Model, kapasitas, warna, logo, dan kemasan dapat disesuaikan bersama tim USAHA SOLUSI BANGSA INDONESIA.</p>
        </div>
        <div class="sk-package-grid">
          @foreach($featuredFlashdisks as $item)
            <article class="sk-package-card">
              <img src="{{ asset('images/products/Flashdisk/' . rawurlencode(basename($item['image']))) }}" alt="{{ $item['title'] }} USAHA SOLUSI BANGSA INDONESIA" loading="lazy">
              <span class="sk-custom-badge">Custom By Request</span>
              <div>
                <p class="eyebrow">{{ $item['tag'] }}</p>
                <h3 class="h3">{{ $item['title'] }}</h3>
                <p>{{ $item['description'] }}</p>
              </div>
            </article>
          @endforeach
        </div>
        <div class="center cg-section-cta"><a href="{{ $whatsapp }}" class="btn b-red" target="_blank" rel="noopener noreferrer">Konsultasikan Model yang Cocok</a></div>
      </div>
    </section>

    <section class="s sk-benefits" id="keunggulanhervent">
      <div class="wrap cg-two-col">
        <div><p class="eyebrow">Keunggulan USAHA SOLUSI BANGSA INDONESIA</p><h2 class="h2">Flashdisk yang Membawa <span class="hl">Cerita Brand Anda</span></h2><p class="lede">Kami membantu dari pemilihan model hingga proses produksi agar corporate gift Anda tampil relevan, fungsional, dan berkesan.</p></div>
        <div class="cg-benefit-list">
          @foreach([
            ['Bebas Pilih Model dan Kapasitas', 'Pilih model, kapasitas, warna, material, dan finishing yang sesuai dengan karakter perusahaan Anda.'],
            ['Logo Tampil Profesional', 'Logo dapat diaplikasikan pada produk atau kemasan untuk menjaga identitas brand tetap terlihat rapi.'],
            ['Gratis Desain dan Mockup', 'Lihat visual penempatan logo dan konsep kemasan terlebih dahulu sebelum produksi dimulai.'],
            ['Cocok untuk Berbagai Momen', 'Ideal untuk seminar, onboarding, gathering, anniversary, apresiasi klien, dan hadiah akhir tahun.'],
            ['Legalitas Resmi', 'Dokumen vendor dan faktur pajak tersedia untuk kebutuhan pengadaan perusahaan maupun instansi.'],
          ] as $index => [$title, $text])
            <article><span>0{{ $index + 1 }}</span><div><h3 class="h3">{{ $title }}</h3><p>{{ $text }}</p></div></article>
          @endforeach
        </div>
      </div>
    </section>

    <section class="s sk-gallery" id="portofolio">
      <div class="wrap"><div class="center"><p class="eyebrow">Portofolio</p><h2 class="h2">Hasil Produksi Flashdisk Custom untuk <span class="hl">Berbagai Klien</span></h2><p class="lede">Dokumentasi hasil cetak dan produksi flashdisk custom USAHA SOLUSI BANGSA INDONESIA untuk BUMN, instansi pemerintah, universitas, dan korporasi terkemuka.</p></div>
        <div class="sk-gallery-grid">
          @foreach($galleryFlashdisks as $image)
            <img src="{{ asset('images/products/Flashdisk/' . rawurlencode(basename($image))) }}" alt="Hasil produksi flashdisk custom USAHA SOLUSI BANGSA INDONESIA" loading="lazy">
          @endforeach
        </div>
      </div>
    </section>

    <section class="s cg-reviews sk-reviews">
      <div class="wrap"><div class="center"><p class="eyebrow">Testimoni</p><h2 class="h2">Kami Tidak Mengatakan Kami Terbaik, <span class="hl">Merekalah yang Mengatakannya</span></h2><p class="lede">Dipercaya lebih dari 10000 customer perusahaan dan instansi.</p></div>
        <div class="cg-review-grid sk-testimonial-grid">
          @foreach([
            ['Asraini Audia Hardarinata', 'Custom souvenir ke Bandung karena di Karawang harganya jauh lebih tinggi. USAHA SOLUSI BANGSA INDONESIA terbaik dari pelayanan, harga, dan kualitasnya.', '4 ulasan · 9 foto'],
            ['Sri Suci Wijayanti', 'Produk bagus sesuai yang ditawarkan. Pelayanannya ramah dan baik, jadi untuk yang mencari merchandise jangan ragu pesan di USAHA SOLUSI BANGSA INDONESIA.', '2 ulasan · 3 foto'],
            ['Nabila Rifda', 'Pertama kali pesan dan sangat puas dengan servicenya. Admin ramah, helpful, sabar saat revisi desain, dan waktu pengerjaan sesuai ekspektasi.', 'Local Guide · 77 ulasan'],
          ] as [$name, $quote, $meta])
            <blockquote><span class="cg-stars" aria-label="5 dari 5 bintang">★★★★★</span><p>“{{ $quote }}”</p><footer><strong>{{ $name }}</strong><span>{{ $meta }}</span></footer></blockquote>
          @endforeach
        </div>
        <p class="cg-review-disclaimer">*Ulasan nyata klien USAHA SOLUSI BANGSA INDONESIA yang dirangkum dari Google Reviews.</p>
        <h3 class="cg-google-title">Review Google Kami</h3>
        <div class="cg-google-grid">
          @foreach(['images/products/Testimoni/Hampers.jpg', 'images/products/Testimoni/Giftset.jpg', 'images/products/Testimoni/Flashdisk.jpg'] as $image)
            <a class="cg-google-card" href="{{ $googleMaps }}" target="_blank" rel="noopener noreferrer" aria-label="Lihat ulasan USAHA SOLUSI BANGSA INDONESIA di Google Maps"><img class="cg-google-review-image" src="{{ asset($image) }}" alt="Review klien USAHA SOLUSI BANGSA INDONESIA" loading="lazy"><div class="cg-google-card-foot"><span>Lihat review asli di Google Maps</span><span aria-hidden="true">→</span></div></a>
          @endforeach
        </div>
      </div>
    </section>

    <section class="s cg-guarantee"><div class="wrap cg-guarantee-box"><div class="cg-guarantee-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2.75 20 6v5.7c0 4.75-3.4 8.1-8 9.55-4.6-1.45-8-4.8-8-9.55V6l8-3.25Z"/><path d="m8.7 12 2.15 2.15 4.45-4.45"/></svg></div><div><p class="eyebrow">Garansi USAHA SOLUSI BANGSA INDONESIA</p><h2 class="h2">Garansi yang Membuat Anda Tenang</h2><p>Hasil tidak sesuai mockup atau ada cacat produksi? Laporkan maksimal 7 hari setelah barang diterima dengan foto, dan unit akan kami ganti.</p></div></div></section>

    <section class="s cg-faq" id="faq"><div class="wrap"><div class="center"><p class="eyebrow">Pertanyaan</p><h2 class="h2">Pertanyaan Seputar Flashdisk Custom</h2></div><div class="cg-faq-list">
      @foreach([
        ['Apakah bisa custom logo dan warna?', 'Bisa. Logo, warna, model, kapasitas, dan penempatan desain dapat disesuaikan dengan identitas brand perusahaan Anda.'],
        ['Apakah tersedia kemasan custom?', 'Bisa. Kemasan dapat dibicarakan sesuai kebutuhan acara, jumlah, dan pengalaman penerima yang ingin dibangun.'],
        ['Apakah bisa dibuatkan mockup terlebih dahulu?', 'Bisa. Tim desain USAHA SOLUSI BANGSA INDONESIA membantu membuat visual penempatan logo sebelum produksi dimulai.'],
        ['Berapa lama waktu produksinya?', 'Estimasi bergantung pada jumlah, model, spesifikasi, dan jadwal produksi. Tim kami akan mengonfirmasi timeline setelah brief diterima.'],
        ['Apakah tersedia faktur pajak?', 'Tersedia. USAHA SOLUSI BANGSA INDONESIA dapat menyiapkan faktur pajak serta dokumen vendor untuk kebutuhan administrasi perusahaan dan instansi.'],
      ] as [$question, $answer])<details><summary>{{ $question }} <span aria-hidden="true">+</span></summary><p>{{ $answer }}</p></details>@endforeach
    </div></div></section>

    <section class="s cg-closing" id="konsultasi"><div class="wrap cg-closing-grid"><div><p class="eyebrow">Mulai konsultasi</p><h2 class="h2">Berikan Brand Anda Media untuk <span>Selalu Diingat.</span></h2><p class="lede">Ceritakan jumlah kebutuhan, model yang disukai, tanggal acara, dan perkiraan budget. Kami akan bantu pilihkan opsi yang realistis.</p><div class="cg-closing-actions"><a href="{{ $whatsapp }}" class="btn b-light" target="_blank" rel="noopener noreferrer">WhatsApp 0811-367-905</a><a href="mailto:cs@hervent.co.id" class="btn b-outline-light">cs@hervent.co.id</a></div></div><address class="cg-address-card"><strong>Kantor pusat — Bandung</strong><span>Komplek Istana Kawaluyaan RW04, Jl. Kawaluyaan Indah XVII No.11, Jatisari, Buahbatu, Kota Bandung 40286</span></address></div></section>
  </main>

  <footer class="cg-footer"><div class="wrap cg-footer-grid"><div class="cg-footer-brand"><img src="{{ asset('images/Logo Hervent Footer Website.png') }}" alt="USAHA SOLUSI BANGSA INDONESIA"><p>CV. USAHA SOLUSI BANGSA INDONESIA. Corporate gift, promotional merchandise, dan souvenir kantor custom sejak 2009.</p><a class="cg-footer-site" href="https://hervent.co.id">Kunjungi hervent.co.id <span aria-hidden="true">↗</span></a></div><nav class="cg-footer-links" aria-label="Tautan cepat"><h2>Tautan cepat</h2><a href="https://hervent.co.id">Beranda</a><a href="#produk-flashdisk">Pilihan flashdisk</a><a href="#faq">FAQ</a><a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer">Konsultasi gratis</a></nav><address class="cg-footer-contact"><h2>Kontak</h2><a href="tel:+622287324188">(022) 87324188</a><a href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer">0811-367-905</a><a href="mailto:cs@hervent.co.id">cs@hervent.co.id</a><span>Bandung, Indonesia</span></address></div><div class="wrap cg-footer-bottom"><span>© {{ date('Y') }} USAHA SOLUSI BANGSA INDONESIA. All rights reserved.</span><span>Flashdisk custom untuk corporate gift dan souvenir kantor.</span></div></footer>

  <style>
    .fd-float-wa {
      position: fixed;
      right: max(24px, env(safe-area-inset-right));
      bottom: max(24px, env(safe-area-inset-bottom));
      z-index: 120;
      display: inline-flex;
      align-items: center;
      gap: 14px;
      text-decoration: none;
      transition: transform .18s ease, bottom .25s ease;
    }
    .fd-float-wa-bubble {
      display: grid;
      gap: 2px;
      background: #ffffff;
      color: #374151;
      padding: 12px 20px;
      border-radius: 16px;
      border: 1px solid rgba(0, 0, 0, .06);
      font: 400 14.5px/1.25 var(--f-body, 'Plus Jakarta Sans', sans-serif);
      box-shadow: 0 10px 26px rgba(0, 0, 0, .15);
      text-align: left;
      white-space: nowrap;
      transition: transform .18s ease, box-shadow .18s ease;
    }
    .fd-float-wa-bubble strong {
      font: 800 16px/1.2 var(--f-head, 'Plus Jakarta Sans', sans-serif);
      color: #1f2937;
    }
    .fd-float-wa-icon {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background: #25d366;
      color: #ffffff;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 10px 26px rgba(37, 211, 102, .4);
      flex: none;
      transition: transform .18s ease, background .18s ease, box-shadow .18s ease;
    }
    .fd-float-wa-icon svg {
      width: 32px;
      height: 32px;
      display: block;
      fill: currentColor;
      flex: none;
    }
    .fd-float-wa-mobile {
      display: none;
    }
    .fd-float-wa:hover .fd-float-wa-bubble {
      transform: translateX(-2px);
      box-shadow: 0 14px 32px rgba(0, 0, 0, .2);
    }
    .fd-float-wa:hover .fd-float-wa-icon {
      background: #1ebe5d;
      transform: scale(1.06) rotate(-4deg);
      box-shadow: 0 14px 32px rgba(22, 163, 74, .52);
    }
    .fd-float-wa:focus-visible {
      outline: 3px solid #ffb3a8;
      outline-offset: 4px;
      border-radius: 20px;
    }
    @media (max-width: 640px) {
      .fd-float-wa {
        right: max(12px, env(safe-area-inset-right));
        bottom: max(12px, env(safe-area-inset-bottom));
        flex-direction: row-reverse;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 999px;
        background: #25d366;
        border: 2px solid rgba(255, 255, 255, .9);
        box-shadow: 0 10px 24px rgba(22, 163, 74, .4);
      }
      .fd-float-wa:hover,
      .fd-float-wa:active {
        background: #1ebe5d;
      }
      .fd-float-wa-bubble {
        display: none;
      }
      .fd-float-wa-mobile {
        display: inline;
        color: #ffffff;
        font: 700 13.5px/1 var(--f-head, 'Plus Jakarta Sans', sans-serif);
        white-space: nowrap;
      }
      .fd-float-wa-icon {
        width: 22px;
        height: 22px;
        background: transparent;
        box-shadow: none;
      }
      .fd-float-wa-icon svg {
        width: 22px;
        height: 22px;
      }
      .fd-float-wa:hover .fd-float-wa-icon {
        background: transparent;
        box-shadow: none;
        transform: none;
      }
    }
  </style>
  <a class="fd-float-wa" href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer" aria-label="Ingin Penawaran Terbaik? Chat Whatsapp" title="Chat Whatsapp" data-open-wa-modal data-product="Flashdisk" data-promo-code="FD">
    <span class="fd-float-wa-bubble" aria-hidden="true"><span>Ingin Penawaran Terbaik?</span><strong>Chat Whatsapp</strong></span>
    <span class="fd-float-wa-mobile" aria-hidden="true">Chat WA Sekarang</span>
    <span class="fd-float-wa-icon" aria-hidden="true">
      <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.5a9.5 9.5 0 0 0-8.2 14.3L2.5 21.5l4.8-1.3A9.5 9.5 0 1 0 12 2.5zm0 1.8a7.7 7.7 0 1 1-4 14.3l-.3-.2-2.8.8.8-2.7-.2-.3A7.7 7.7 0 0 1 12 4.3zM8.6 7.6c-.2 0-.5.1-.7.4-.3.3-1 1-1 2.4s1 2.8 1.2 3c.1.2 2 3.1 4.9 4.3 2.4 1 2.9.8 3.4.7.5-.1 1.7-.7 1.9-1.4.2-.7.2-1.2.2-1.4l-.5-.3-1.9-.9c-.3-.1-.5-.1-.7.1l-.9 1.1c-.2.2-.3.2-.6.1-.3-.2-1.2-.4-2.3-1.4-.9-.8-1.4-1.7-1.6-2-.2-.3 0-.5.1-.6l.4-.5.3-.5v-.5l-.9-2.1c-.2-.5-.4-.5-.6-.5z"/></svg>
    </span>
  </a>
  @include('partials.whatsapp-banner-modal', ['interceptAllWa' => true, 'preservePageCode' => true])
</body>
</html>
