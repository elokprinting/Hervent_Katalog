@php
  $isSingleService = is_array($service);
  $activeService = $isSingleService ? $service : $services->first();
  $promoCode = $isSingleService ? $service['promo_code'] : '[HS]';
  $promoCodeClean = $isSingleService ? $service['promo_code_clean'] : 'HS';
  $canonicalUrl = $isSingleService ? route('local.service.index', $service['slug']) : route('local.services.hub');
  $pageTitle = $isSingleService
    ? ('Area Layanan ' . $service['name'] . ' Seluruh Indonesia | HERVENT')
    : 'Direktori Layanan Souvenir & Seminar Kit Seluruh Indonesia | HERVENT';
  $pageDesc = $isSingleService
    ? ('Cek layanan pemesanan dan pengiriman ' . $service['name'] . ' custom logo dari HERVENT Bandung ke berbagai kota & kabupaten di Indonesia.')
    : 'Direktori 5 layanan souvenir & merchandise custom HERVENT (Seminar Kit, Corporate Gift, Tumbler, Buku Agenda, Flashdisk) untuk pengiriman ke seluruh Indonesia.';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>{{ $pageTitle }}</title>
  <meta name="description" content="{{ $pageDesc }}">
  <meta name="robots" content="{{ !empty($seoIndexable) ? 'index, follow' : 'noindex, follow' }}">
  <meta name="theme-color" content="#B81A1F">
  <link rel="canonical" href="{{ $canonicalUrl }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>{!! file_get_contents(public_path('css/local-seo-troole.css')) !!}</style>
  <link rel="icon" type="image/png" href="{{ asset('images/Icon Logo.png') }}">
</head>
<body>
  <header class="tr-hd">
    <div class="w">
      <a class="tr-logo" href="{{ route('home') }}"><img src="{{ asset('images/lp-2026/img-2b2441ce806f.png') }}" alt="HERVENT"></a>
      <nav class="tr-nav">
        <a href="{{ route('local.services.hub') }}">Semua Layanan</a>
        <a href="#daftar-daerah">Daftar Daerah</a>
        @if($isSingleService)
          <a href="{{ route($service['pillar_route']) }}">LP Utama {{ $service['short_name'] }}</a>
        @endif
      </nav>
      <a class="btn rd sm" href="https://wa.me/62811367905?text={{ urlencode($promoCode . ' Halo HERVENT, saya ingin konsultasi pesanan souvenir custom untuk pengiriman ke daerah kami.') }}" target="_blank" rel="noopener" data-open-wa-modal data-product="{{ $isSingleService ? $service['short_name'] : 'Souvenir Custom' }}" data-promo-code="{{ $promoCodeClean }}">Hubungi Kami</a>
    </div>
  </header>

  <div class="tr-crumb-bar">
    <div class="w">
      <nav class="tr-crumb" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Beranda</a>
        <span aria-hidden="true">›</span>
        @if($isSingleService)
          <a href="{{ route('local.services.hub') }}">Layanan</a>
          <span aria-hidden="true">›</span>
          <span class="cur">{{ $service['name'] }}</span>
        @else
          <span class="cur">Layanan Daerah</span>
        @endif
      </nav>
    </div>
  </div>

  <section class="tr-hero" style="padding-bottom:46px">
    <div class="w" style="grid-template-columns:1fr;max-width:880px;text-align:center">
      <div>
        <div class="tr-badges" style="justify-content:center">
          <span class="tr-pill loc"><i></i>Pengiriman Seluruh Indonesia · Produksi Bandung</span>
        </div>
        <h1>
          @if($isSingleService)
            Layanan <span>{{ $service['name'] }}</span> Per Kota &amp; Kabupaten
          @else
            5 Layanan <span>Souvenir &amp; Seminar Kit Custom</span> Seluruh Indonesia
          @endif
        </h1>
        <p class="lead" style="margin-left:auto;margin-right:auto">Pilih kategori produk dan kota/kabupaten tujuan Anda untuk melihat katalog, estimasi pengiriman dari workshop Bandung, profil wilayah, serta panduan pemesanan.</p>
        @if($isSingleService)
          <div class="tr-acts" style="justify-content:center">
            <a class="btn rd" href="#daftar-daerah">Pilih Daerah ({{ $totalRegions }} Wilayah Aktif)</a>
            <a class="btn ol" href="{{ route($service['pillar_route']) }}">Lihat Halaman Utama {{ $service['short_name'] }} →</a>
          </div>
        @endif
      </div>
    </div>
  </section>

  <section class="sec tint" style="padding-top:46px;padding-bottom:46px">
    <div class="w ct">
      <div class="eb">5 Kategori Landing Page</div>
      <h2 class="h2">Pilih Kategori Produk HERVENT</h2>
      <div class="hub-services">
        @foreach($services as $svc)
          <a class="hub-svc {{ ($isSingleService && $svc['slug'] === $service['slug']) ? 'active' : '' }}" href="{{ route('local.service.index', $svc['slug']) }}">
            <small>{{ $svc['promo_code'] }}</small>
            <b>{{ $svc['name'] }}</b>
            <span>{{ $svc['spec_price'] }} · {{ $svc['spec_moq'] }}</span>
          </a>
        @endforeach
      </div>
    </div>
  </section>

  <section class="sec" id="daftar-daerah">
    <div class="w ct">
      <div class="eb">Cakupan Wilayah Aktif</div>
      <h2 class="h2">Pilih Kota / Kabupaten untuk <span class="red">{{ $activeService['short_name'] }}</span></h2>
      <p class="ld">Setiap halaman memuat informasi pengiriman dari Bandung, daftar kecamatan, profil wilayah Kemendagri, katalog produk, dan FAQ spesifik daerah.</p>

      @foreach($groupedRegions as $groupName => $regionItems)
        <div class="hub-region">
          <h3>{{ $groupName }}</h3>
          <div class="hub-cities">
            @foreach($regionItems as $reg)
              <a class="hub-city" href="{{ route('local.service.region', [$activeService['slug'], $reg['slug']]) }}">
                <div>
                  <b>{{ $activeService['short_name'] }} {{ $reg['name'] }}</b>
                  <span>{{ $reg['full_name'] }}, {{ $reg['province'] }} · {{ $reg['shipping_eta'] }}</span>
                </div>
                <em>Buka halaman {{ $reg['name'] }} →</em>
              </a>
            @endforeach
          </div>
        </div>
      @endforeach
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
        <ul><li>Komplek Istana Kawaluyaan RW04, Jl. Kawaluyaan Indah XVII No.11, Jatisari, Buahbatu, Bandung 40286</li></ul>
      </div>
      <div>
        <h5>KONTAK</h5>
        <ul><li>WhatsApp: 0811-367-905</li><li>Telepon: (022) 87324188</li><li>Email: cs@hervent.co.id</li></ul>
      </div>
    </div>
    <div class="w cp">© {{ date('Y') }} HERVENT (PT Aventama Hervent Solusindo). All rights reserved.</div>
  </footer>

  @include('landing.partials.floating-wa-pc', ['waTopic' => $isSingleService ? $service['name'] : 'Souvenir & Seminar Kit Custom', 'waProduct' => $isSingleService ? $service['short_name'] : 'Souvenir Custom'])
</body>
</html>
