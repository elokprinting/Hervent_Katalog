@php
  $promoCode = $service['promo_code'];
  $promoCodeClean = $service['promo_code_clean'];
  $canonicalUrl = route('local.service.region', [$service['slug'], $region['slug']]);
  $serviceHubUrl = route('local.service.index', $service['slug']);
  $pillarUrl = route($service['pillar_route']);
  $pageTitle = $service['name'] . ' ' . $region['name'] . ' Custom & Bergaransi | HERVENT';
  $pageDesc = 'Pesan ' . strtolower($service['name']) . ' custom logo untuk perusahaan, seminar, dan instansi di ' . $region['full_name'] . ', ' . $region['province'] . '. ' . $service['spec_price'] . ', ' . $region['shipping_eta'] . '.';
  $waDefaultMsg = $promoCode . ' Halo HERVENT, saya ingin konsultasi ' . $service['name'] . ' untuk kebutuhan di ' . $region['full_name'] . ' (' . $region['province'] . ').' . "\nProduk/Paket yang diminati: \nJumlah pesanan: \nTanggal kebutuhan: \nMohon info penawaran, estimasi ongkir ke " . $region['name'] . ', dan jadwal produksinya. Terima kasih.';
  $waProductLabel = $service['short_name'] . ' - ' . $region['name'];

  $lpAssetUrl = static function (string $rel): string {
    if (str_starts_with($rel, 'images/lp-2026/')) {
      return route('lp.media', basename($rel));
    }
    return asset($rel);
  };
  $allFaqs = array_merge($region['faq_local'] ?? [], $service['faq_core'] ?? []);

  $schemas = [
    [
      '@context' => 'https://schema.org',
      '@type' => 'Service',
      'name' => $service['name'] . ' ' . $region['name'],
      'description' => $pageDesc,
      'provider' => [
        '@type' => 'Organization',
        'name' => 'HERVENT (PT Aventama Hervent Solusindo)',
        'url' => route('home'),
      ],
      'areaServed' => [
        '@type' => 'AdministrativeArea',
        'name' => $region['full_name'] . ', ' . $region['province'],
      ],
    ],
    [
      '@context' => 'https://schema.org',
      '@type' => 'BreadcrumbList',
      'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Layanan', 'item' => route('local.services.hub')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $service['short_name'], 'item' => $serviceHubUrl],
        ['@type' => 'ListItem', 'position' => 4, 'name' => $region['name'], 'item' => $canonicalUrl],
      ],
    ],
    [
      '@context' => 'https://schema.org',
      '@type' => 'FAQPage',
      'mainEntity' => array_map(fn (array $f): array => [
        '@type' => 'Question',
        'name' => $f['q'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
      ], $allFaqs),
    ],
  ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <!-- Google Tag Manager -->
  <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','GTM-PG99TCB8');</script>
  <!-- End Google Tag Manager -->
  <title>{{ $pageTitle }}</title>
  <meta name="description" content="{{ $pageDesc }}">
  <meta name="robots" content="{{ !empty($seoIndexable) ? 'index, follow' : 'noindex, follow' }}">
  <meta name="theme-color" content="#B81A1F">
  <link rel="canonical" href="{{ $canonicalUrl }}">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="id_ID">
  <meta property="og:title" content="{{ $pageTitle }}">
  <meta property="og:description" content="{{ $pageDesc }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>{!! file_get_contents(public_path('css/local-seo-troole.css')) !!}</style>
  <link rel="icon" type="image/png" href="{{ asset('images/Icon Logo.png') }}">
  <script type="application/ld+json">{!! json_encode($schemas, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
</head>
<body>
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-PG99TCB8" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>

  <header class="tr-hd">
    <div class="w">
      <a class="tr-logo" href="{{ route('home') }}">
        <img src="{{ asset('images/lp-2026/img-2b2441ce806f.png') }}" alt="HERVENT">
      </a>
      <nav class="tr-nav" aria-label="Navigasi Halaman">
        <a href="#katalog">Katalog</a>
        <a href="#portofolio">Portofolio</a>
        <a href="#cara-pesan">Cara Pesan</a>
        <a href="#profil-daerah">Area {{ $region['name'] }}</a>
        <a href="#faq">FAQ</a>
      </nav>
      <a class="btn rd sm" href="https://wa.me/62811367905?text={{ urlencode($waDefaultMsg) }}" target="_blank" rel="noopener" data-open-wa-modal data-product="{{ $waProductLabel }}" data-promo-code="{{ $promoCodeClean }}">
        Hubungi Kami
      </a>
    </div>
  </header>

  <div class="tr-crumb-bar">
    <div class="w">
      <nav class="tr-crumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Beranda</a>
        <span aria-hidden="true">›</span>
        <a href="{{ route('local.services.hub') }}">Layanan</a>
        <span aria-hidden="true">›</span>
        <a href="{{ $serviceHubUrl }}">{{ $service['short_name'] }}</a>
        <span aria-hidden="true">›</span>
        <span class="cur">{{ $region['name'] }}</span>
      </nav>
    </div>
  </div>

  <section class="tr-hero" id="top">
    <div class="w">
      <div>
        <div class="tr-badges">
          <span class="tr-pill loc"><i></i>Melayani {{ $region['name'] }} &amp; Sekitarnya</span>
          <span class="tr-pill rate"><b>★ 4.9/5.0</b> Google Maps · 10.000+ Customer</span>
        </div>
        <h1>{{ $service['name'] }} <span>{{ $region['name'] }}</span></h1>
        <p class="lead">{{ $service['hero_subtitle'] }} {{ $region['local_focus'] }}</p>
        <div class="tr-acts">
          <a class="btn gr" href="https://wa.me/62811367905?text={{ urlencode($waDefaultMsg) }}" target="_blank" rel="noopener" data-open-wa-modal data-product="{{ $waProductLabel }}" data-promo-code="{{ $promoCodeClean }}">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.5a9.5 9.5 0 0 0-8.2 14.3L2.5 21.5l4.8-1.3A9.5 9.5 0 1 0 12 2.5zm0 1.8a7.7 7.7 0 1 1-4 14.3l-.3-.2-2.8.8.8-2.7-.2-.3A7.7 7.7 0 0 1 12 4.3zM8.6 7.6c-.2 0-.5.1-.7.4-.3.3-1 1-1 2.4s1 2.8 1.2 3c.1.2 2 3.1 4.9 4.3 2.4 1 2.9.8 3.4.7.5-.1 1.7-.7 1.9-1.4.2-.7.2-1.2.2-1.4l-.5-.3-1.9-.9c-.3-.1-.5-.1-.7.1l-.9 1.1c-.2.2-.3.2-.6.1-.3-.2-1.2-.4-2.3-1.4-.9-.8-1.4-1.7-1.6-2-.2-.3 0-.5.1-.6l.4-.5.3-.5v-.5l-.9-2.1c-.2-.5-.4-.5-.6-.5z"/></svg>
            Konsultasi Sekarang
          </a>
          <a class="btn ol" href="#katalog">Cek Harga &amp; Katalog</a>
        </div>
        <ul class="tr-mini-checks">
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>Gratis Desain &amp; Mockup</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>Sedia Faktur Pajak PPN</li>
          <li><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>Garansi 100% Aman</li>
        </ul>
      </div>

      <div class="tr-hero-card">
        <div class="tr-hero-img">
          <img src="{{ $lpAssetUrl($service['hero_image']) }}" alt="{{ $service['name'] }} {{ $region['name'] }} HERVENT">
        </div>
        <div class="tr-hero-foot">
          <div>
            <b>{{ $service['hero_callout_title'] }}</b>
            <span>{{ $service['hero_callout_sub'] }}</span>
          </div>
          <a class="btn dk sm" href="#katalog">Lihat Katalog</a>
        </div>
      </div>
    </div>
  </section>

  @include('landing.partials.client-logos-marquee')

  <section class="sec" id="keunggulan">
    <div class="w">
      <div class="tr-val">
        <div class="tr-val-img">
          <img src="{{ asset($service['value_image']) }}" alt="{{ $service['value_title'] }} di {{ $region['name'] }}" loading="lazy">
        </div>
        <div>
          <div class="eb">Pengadaan B2B &amp; B2G · {{ $region['name'] }}</div>
          <h2 class="h2">{{ $service['value_title'] }}</h2>
          <p class="ld" style="margin-top:12px">{{ $service['value_desc'] }}</p>
          <div class="tr-chips">
            <span class="tr-chip"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>Custom Logo &amp; Mockup</span>
            <span class="tr-chip"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>Legalitas &amp; Faktur Pajak</span>
            <span class="tr-chip"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>Garansi Klaim 7 Hari</span>
          </div>
          <div class="tr-specbar">
            <div class="tr-spec"><small>Minimum Order</small><b>{{ $service['spec_moq'] }}</b></div>
            <div class="tr-spec"><small>Kisaran Harga</small><b>{{ $service['spec_price'] }}</b></div>
            <div class="tr-spec"><small>Estimasi Produksi</small><b>{{ $service['spec_lead'] }}</b></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="sec tint" style="padding-top:46px;padding-bottom:46px">
    <div class="w">
      <div class="tr-ship">
        <div>
          <div class="eb">Pengiriman dari Workshop Bandung</div>
          <h2>Pengiriman Aman &amp; Tepat Waktu ke {{ $region['full_name'] }}</h2>
          <p>{{ $region['shipping_courier'] }}</p>
          <div class="tr-acts" style="margin-top:18px">
            <a class="btn gr sm" href="https://wa.me/62811367905?text={{ urlencode($waDefaultMsg) }}" target="_blank" rel="noopener" data-open-wa-modal data-product="{{ $waProductLabel }}" data-promo-code="{{ $promoCodeClean }}">Cek Estimasi Ongkir ke {{ $region['name'] }}</a>
          </div>
        </div>
        <div class="tr-ship-meta">
          <div><small>Estimasi Pengiriman</small><b>{{ $region['shipping_eta'] }}</b></div>
          <div><small>Saran Waktu Pemesanan</small><b>{{ $region['order_lead_time'] }}</b></div>
          <div><small>Cakupan Wilayah</small><b>{{ $region['kecamatan_count'] }} Kecamatan di {{ $region['full_name'] }}</b></div>
        </div>
      </div>
    </div>
  </section>

  <section class="sec" id="portofolio">
    <div class="w ct">
      <div class="eb">Portofolio Produksi</div>
      <h2 class="h2">Contoh Hasil Produksi {{ $service['short_name'] }} <span class="red">HERVENT</span></h2>
      <p class="ld">Referensi nyata hasil cetak logo, pemilihan material, dan pengemasan yang telah dikerjakan untuk berbagai perusahaan dan instansi.</p>
      <div class="tr-port">
        @foreach($service['portfolio'] as $idx => $photo)
          <figure>
            <img src="{{ asset($photo) }}" alt="Hasil produksi {{ $service['short_name'] }} HERVENT #{{ $idx + 1 }} untuk klien {{ $region['name'] }}" loading="lazy">
          </figure>
        @endforeach
      </div>
      <div style="margin-top:26px">
        <a class="btn gr" href="https://wa.me/62811367905?text={{ urlencode($waDefaultMsg) }}" target="_blank" rel="noopener" data-open-wa-modal data-product="{{ $waProductLabel }}" data-promo-code="{{ $promoCodeClean }}">Tanyakan Alternatif Lainnya via WA</a>
      </div>
    </div>
  </section>

  <section class="sec tint" id="katalog">
    <div class="w ct">
      <div class="eb">Katalog &amp; Kisaran Harga</div>
      <h2 class="h2">Pilihan {{ $service['name'] }} untuk Acara di <span class="red">{{ $region['name'] }}</span></h2>
      <p class="ld">Pilih produk atau paket sesuai anggaran Anda. Semua pilihan siap dicetak logo perusahaan atau instansi dengan mockup gratis sebelum produksi.</p>
      <div class="tr-cat">
        @foreach($service['catalog'] as $item)
          @php
            $itemMsg = $promoCode . ' Halo HERVENT, saya tertarik dengan ' . $service['short_name'] . ' model/paket ' . $item['name'] . ' (' . $item['price'] . ') untuk kebutuhan di ' . $region['full_name'] . ".\nJumlah pesanan: \nTanggal kebutuhan: \nMohon info penawaran resmi & estimasi ongkir ke " . $region['name'] . '.';
          @endphp
          <article class="tr-item">
            <div class="tr-item-img">
              <img src="{{ $lpAssetUrl($item['image']) }}" alt="{{ $service['short_name'] }} {{ $item['name'] }} {{ $region['name'] }}" loading="lazy">
              @if(!empty($item['tag']))
                <span class="tr-tag">{{ $item['tag'] }}</span>
              @endif
            </div>
            <div class="tr-item-body">
              <h3>{{ $item['name'] }}</h3>
              <div class="tr-item-spec">{{ $item['spec'] }}</div>
              <div class="tr-item-price">
                <b>{{ $item['price'] }}</b>
                <span>{{ $service['unit_label'] }}</span>
              </div>
              <p class="tr-item-desc">{{ $item['items'] }}</p>
              <div class="tr-item-cta">
                <a class="btn dk" href="https://wa.me/62811367905?text={{ urlencode($itemMsg) }}" target="_blank" rel="noopener" data-open-wa-modal data-product="{{ $waProductLabel }}" data-promo-code="{{ $promoCodeClean }}" data-wa-context="Pilihan: {{ $service['short_name'] }} {{ $item['name'] }} ({{ $item['price'] }}) · Tujuan: {{ $region['name'] }}" data-wa-label="{{ $item['name'] }} · {{ $region['name'] }}">Tanya / Pesan</a>
              </div>
            </div>
          </article>
        @endforeach
      </div>
      <div style="margin-top:26px">
        <a class="btn ol" href="{{ $pillarUrl }}">Buka Halaman Lengkap &amp; Kalkulator {{ $service['short_name'] }} →</a>
      </div>
    </div>
  </section>

  <section class="sec" id="cara-pesan">
    <div class="w ct">
      <div class="eb">Alur Pemesanan Mudah</div>
      <h2 class="h2">Cara Pesan {{ $service['short_name'] }} dari <span class="red">{{ $region['name'] }}</span></h2>
      <p class="ld">Seluruh proses konsultasi, desain, hingga persetujuan mockup dapat dilakukan 100% online tanpa perlu datang ke Bandung.</p>
      <div class="tr-steps">
        <article class="tr-step"><div class="tr-step-num">1</div><h3>Pilih Produk &amp; Jumlah</h3><p>Pilih paket/model dari katalog dan informasikan jumlah peserta serta tanggal acara di {{ $region['name'] }}.</p></article>
        <article class="tr-step"><div class="tr-step-num">2</div><h3>Gratis Desain &amp; Mockup</h3><p>Kirim logo perusahaan/instansi Anda, tim kami buatkan preview mockup penempatan logo secara gratis.</p></article>
        <article class="tr-step"><div class="tr-step-num">3</div><h3>Quotation &amp; Konfirmasi PO</h3><p>Terima penawaran resmi lengkap dengan estimasi ongkir ke {{ $region['name'] }} dan opsi faktur pajak PPN.</p></article>
        <article class="tr-step"><div class="tr-step-num">4</div><h3>Produksi, QC &amp; Kirim</h3><p>Pesanan diproduksi, lolos quality control, dikemas aman, dan dikirim terjadwal menuju {{ $region['name'] }}.</p></article>
      </div>
    </div>
  </section>

  <section class="sec tint" id="profil-daerah">
    <div class="w ct">
      <div class="eb">Layanan Lokal · {{ $region['province'] }}</div>
      <h2 class="h2">{{ $service['name'] }} di <span class="red">{{ $region['full_name'] }}</span></h2>
      <p class="ld">Informasi jangkauan wilayah, profil daerah, dan segmen kebutuhan acara yang dilayani HERVENT di {{ $region['full_name'] }}.</p>

      <div class="el-wrap">
        <article class="el-box">
          <h3>Kebutuhan {{ $service['short_name'] }} di {{ $region['name'] }}</h3>
          <p class="el-sub">{{ $region['local_focus'] }}</p>
          <div class="el-seg-list">
            @foreach(($region['venue_segments'] ?? []) as $seg)
              <div class="el-seg">{{ $seg }}</div>
            @endforeach
          </div>
          <h4 style="margin-top:22px;font-size:15px;font-weight:800">Melayani Pengiriman ke Seluruh Kecamatan di {{ $region['full_name'] }}</h4>
          <div class="el-kec">
            @foreach(($region['kecamatan_list'] ?? []) as $kec)
              <span>{{ $kec }}</span>
            @endforeach
          </div>
        </article>

        <article class="el-box">
          <div class="eb">Profil Kota / Daerah</div>
          <h3 style="margin-top:4px">Mengenal {{ $region['full_name'] }}</h3>
          <p class="el-sub">{{ $region['province'] }} · Data Wilayah {{ $region['data_date'] }}</p>
          <div class="el-stats">
            <div class="el-stat"><b>{{ $region['kemendagri_code'] }}</b><span>Kode Kemendagri</span></div>
            <div class="el-stat"><b>{{ $region['kecamatan_count'] }}</b><span>Kecamatan</span></div>
            <div class="el-stat"><b>{{ $region['kelurahan_count'] }}</b><span>Kelurahan / Desa</span></div>
            <div class="el-stat"><b>{{ $region['area_km2'] }}</b><span>Luas Wilayah</span></div>
            <div class="el-stat"><b>{{ $region['population'] }}</b><span>Penduduk</span></div>
          </div>
          <div class="el-prose">
            @foreach(($region['profile_paragraphs'] ?? []) as $para)
              <p>{{ $para }}</p>
            @endforeach
          </div>
          @if(!empty($region['sources']))
            <div class="el-sources">
              <strong>Sumber data &amp; referensi:</strong>
              @foreach($region['sources'] as $src)
                <a href="{{ $src['url'] }}" target="_blank" rel="noopener noreferrer">{{ $src['label'] }}</a>
              @endforeach
            </div>
          @endif
        </article>
      </div>
    </div>
  </section>

  <section class="sec" id="faq">
    <div class="w ct">
      <div class="eb">FAQ {{ $region['name'] }}</div>
      <h2 class="h2">Pertanyaan Seputar {{ $service['short_name'] }} di <span class="red">{{ $region['name'] }}</span></h2>
      <div class="tr-faq">
        @foreach($allFaqs as $idx => $faq)
          <details @if($idx === 0) open @endif>
            <summary>{{ $faq['q'] }}</summary>
            <p>{{ $faq['a'] }}</p>
          </details>
        @endforeach
      </div>
    </div>
  </section>

  <section class="sec tint" id="testimoni">
    <div class="w ct">
      <div class="eb">Testimoni Klien</div>
      <h2 class="h2">Dipercaya Tim Procurement, HR &amp; Panitia Acara</h2>
      <div class="tr-rev">
        <figure class="tr-rev-card">
          <div>
            <div class="tr-stars">★★★★★</div>
            <blockquote>“Pesanan datang sesuai deadline meskipun waktu pengerjaannya sangat mepet. Kualitas barang dan finishing-nya bagus.”</blockquote>
          </div>
          <figcaption>Mr. Febrika Adhi<small>BPN RI · Klien HERVENT</small></figcaption>
        </figure>
        <figure class="tr-rev-card">
          <div>
            <div class="tr-stars">★★★★★</div>
            <blockquote>“HERVENT respons cepat dan support penuh untuk kebutuhan mendesak kami. Layak direkomendasikan untuk pemesanan berulang.”</blockquote>
          </div>
          <figcaption>Ms. Margaretha<small>PT Honda Prospect Motor · Klien HERVENT</small></figcaption>
        </figure>
        <figure class="tr-rev-card">
          <div>
            <div class="tr-stars">★★★★★</div>
            <blockquote>“Pertama kali pesan dan sangat puas dengan servicenya. Admin ramah, helpful, sabar saat revisi desain, dan waktu pengerjaan sesuai ekspektasi.”</blockquote>
          </div>
          <figcaption>Nabila Rifda<small>Ulasan Google · Local Guide</small></figcaption>
        </figure>
      </div>
    </div>
  </section>

  <section class="tr-cta">
    <div class="w">
      <div class="eb">Pesan Sekarang</div>
      <h2>Siap Pesan {{ $service['name'] }} untuk Acara di {{ $region['name'] }}?</h2>
      <p>Kirim jumlah kebutuhan, produk yang diminati, dan tanggal acara Anda. Tim CS HERVENT siap bantu hitung penawaran terbaik beserta estimasi kirim ke {{ $region['name'] }}.</p>
      <div class="tr-cta-pills">
        <span>Custom Desain &amp; Mockup Gratis</span>
        <span>Sedia Faktur Pajak PPN</span>
        <span>Diskon Pemesanan Jumlah Besar</span>
        <span>Cocok untuk Perusahaan &amp; Instansi</span>
      </div>
      <div class="tr-acts">
        <a class="btn gr" href="https://wa.me/62811367905?text={{ urlencode($waDefaultMsg) }}" target="_blank" rel="noopener" data-open-wa-modal data-product="{{ $waProductLabel }}" data-promo-code="{{ $promoCodeClean }}">Minta Penawaran via WhatsApp</a>
        <a class="btn wh" href="#katalog">Lihat Ulang Katalog</a>
      </div>
    </div>
  </section>

  <section class="sec" id="layanan-lain" style="padding-top:50px;padding-bottom:54px">
    <div class="w ct">
      <div class="eb">Layanan HERVENT Lainnya di {{ $region['name'] }}</div>
      <h2 class="h2" style="font-size:clamp(21px,2.4vw,28px)">Produk Souvenir Lain untuk {{ $region['name'] }} &amp; Kota Lain</h2>
      <div class="tr-links">
        @foreach($otherServices as $os)
          <a class="tr-link-pill primary" href="{{ route('local.service.region', [$os['slug'], $region['slug']]) }}">{{ $os['short_name'] }} {{ $region['name'] }}</a>
        @endforeach
      </div>
      @if($otherRegions->isNotEmpty())
        <div class="tr-links" style="margin-top:14px">
          @foreach($otherRegions as $or)
            <a class="tr-link-pill" href="{{ route('local.service.region', [$service['slug'], $or['slug']]) }}">{{ $service['short_name'] }} {{ $or['name'] }}</a>
          @endforeach
          <a class="tr-link-pill primary" href="{{ $serviceHubUrl }}">Semua Area {{ $service['short_name'] }} →</a>
        </div>
      @endif
    </div>
  </section>

  <footer>
    <div class="w fg">
      <div>
        <img src="{{ asset('images/lp-2026/img-a9b4b0ad6927.png') }}" alt="HERVENT">
        <p>PT Aventama Hervent Solusindo<br>Vendor corporate gift, seminar kit, tumbler, buku agenda, dan flashdisk custom dengan pengiriman seluruh Indonesia.</p>
      </div>
      <div>
        <h5>WORKSHOP BANDUNG</h5>
        <ul>
          <li>Komplek Istana Kawaluyaan RW04, Jl. Kawaluyaan Indah XVII No.11, Jatisari, Buahbatu, Bandung 40286</li>
        </ul>
      </div>
      <div>
        <h5>KONTAK</h5>
        <ul>
          <li>WhatsApp: 0811-367-905</li>
          <li>Telepon: (022) 87324188</li>
          <li>Email: cs@hervent.co.id</li>
        </ul>
      </div>
    </div>
    <div class="w cp">© {{ date('Y') }} HERVENT (PT Aventama Hervent Solusindo). All rights reserved.</div>
  </footer>

  <a class="tr-mb-wa" href="https://wa.me/62811367905?text={{ urlencode($waDefaultMsg) }}" target="_blank" rel="noopener" data-open-wa-modal data-product="{{ $waProductLabel }}" data-promo-code="{{ $promoCodeClean }}">
    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.5a9.5 9.5 0 0 0-8.2 14.3L2.5 21.5l4.8-1.3A9.5 9.5 0 1 0 12 2.5zm0 1.8a7.7 7.7 0 1 1-4 14.3l-.3-.2-2.8.8.8-2.7-.2-.3A7.7 7.7 0 0 1 12 4.3zM8.6 7.6c-.2 0-.5.1-.7.4-.3.3-1 1-1 2.4s1 2.8 1.2 3c.1.2 2 3.1 4.9 4.3 2.4 1 2.9.8 3.4.7.5-.1 1.7-.7 1.9-1.4.2-.7.2-1.2.2-1.4l-.5-.3-1.9-.9c-.3-.1-.5-.1-.7.1l-.9 1.1c-.2.2-.3.2-.6.1-.3-.2-1.2-.4-2.3-1.4-.9-.8-1.4-1.7-1.6-2-.2-.3 0-.5.1-.6l.4-.5.3-.5v-.5l-.9-2.1c-.2-.5-.4-.5-.6-.5z"/></svg>
    <span>Chat WA Sekarang</span>
  </a>

  @include('landing.partials.floating-wa-pc', ['waTopic' => $service['name'] . ' di ' . $region['name'], 'waProduct' => $waProductLabel])
</body>
</html>
