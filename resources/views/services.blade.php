<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Layanan Corporate Gift, Seminar Kit &amp; Souvenir Custom | HERVENT</title>
    <meta name="description" content="Layanan HERVENT untuk Paket Seminar Kit, Corporate Gift, Tumbler Custom, Buku Agenda, dan Flashdisk Custom seluruh Indonesia — lengkap dengan garansi, mockup gratis, dan faktur pajak PPN.">
    <meta name="theme-color" content="#B81A1F">
    <link rel="canonical" href="{{ route('services') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="icon" type="image/png" href="{{ asset('images/Icon Logo.png') }}">
    <style>
        .layanan-hub-sec { padding: 4.2rem 0 3.4rem; background: #faf7f4; border-bottom: 1px solid #ece5dd; }
        .layanan-crumb { display: flex; flex-wrap: wrap; align-items: center; gap: .45rem; margin-bottom: 1rem; font-size: .82rem; font-weight: 600; color: rgba(255, 255, 255, .82); }
        .layanan-crumb a { color: #fff; text-decoration: underline; text-underline-offset: 3px; }
        .layanan-svc-grid { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 1rem; margin-top: 2rem; }
        .layanan-svc-card { background: #fff; border: 1.5px solid #e8e1d9; border-radius: 18px; padding: 1.25rem; display: flex; flex-direction: column; justify-content: space-between; gap: .85rem; text-decoration: none; color: inherit; transition: border-color .18s ease, box-shadow .18s ease, transform .18s ease; }
        .layanan-svc-card:hover { border-color: #B81A1F; box-shadow: 0 14px 28px rgba(184, 26, 31, .11); transform: translateY(-2px); }
        .layanan-svc-tag { display: inline-block; font-size: .72rem; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; color: #B81A1F; background: #fdf0ef; padding: .24rem .6rem; border-radius: 999px; width: fit-content; }
        .layanan-svc-card h3 { font-size: 1.05rem; font-weight: 800; line-height: 1.3; color: #1a1a1a; margin: .45rem 0 .35rem; }
        .layanan-svc-card p { font-size: .84rem; line-height: 1.55; color: #5c5c5c; margin: 0; }
        .layanan-svc-meta { padding-top: .75rem; border-top: 1px solid #f0eae3; display: flex; flex-direction: column; gap: .2rem; font-size: .78rem; color: #666; }
        .layanan-svc-meta strong { color: #B81A1F; font-size: .86rem; }
        .layanan-svc-links { display: flex; align-items: center; justify-content: space-between; gap: .5rem; margin-top: .25rem; font-size: .8rem; font-weight: 700; color: #741B1D; }
        .layanan-area-box { margin-top: 2.5rem; background: #fff; border: 1.5px solid #e8e1d9; border-radius: 20px; padding: 1.75rem; }
        .layanan-area-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: 1.25rem; }
        .layanan-area-head h3 { font-size: 1.25rem; font-weight: 800; color: #1a1a1a; margin: .25rem 0 0; }
        .layanan-area-head p { font-size: .88rem; color: #5c5c5c; margin: 0; max-width: 58ch; }
        .layanan-city-groups { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.25rem; }
        .layanan-city-group { background: #faf7f4; border: 1px solid #ece5dd; border-radius: 14px; padding: 1rem 1.15rem; }
        .layanan-city-group h4 { font-size: .88rem; font-weight: 800; color: #741B1D; margin: 0 0 .7rem; text-transform: uppercase; letter-spacing: .06em; }
        .layanan-city-pills { display: flex; flex-wrap: wrap; gap: .5rem; }
        .layanan-city-pill { display: inline-flex; align-items: center; gap: .35rem; padding: .42rem .85rem; border-radius: 999px; background: #fff; border: 1px solid #dfd6cc; font-size: .8rem; font-weight: 600; color: #2b2b2b; text-decoration: none; transition: border-color .15s, color .15s, background .15s; }
        .layanan-city-pill:hover { border-color: #B81A1F; color: #B81A1F; background: #fdf0ef; }
        @media (max-width: 1120px) {
            .layanan-svc-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        @media (max-width: 760px) {
            .layanan-svc-grid { grid-template-columns: 1fr; }
            .layanan-city-groups { grid-template-columns: 1fr; }
            .layanan-area-box { padding: 1.25rem; }
        }
    </style>
</head>
<body class="services-page">
    <svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
        <defs>
            <pattern id="servicesPattern" width="120" height="120" patternUnits="userSpaceOnUse">
                <path d="M0 0 L60 0 A60 60 0 0 1 0 60 Z" fill="currentColor"/>
                <path d="M60 60 L60 45 L75 45 L75 30 L90 30 L90 15 L105 15 L105 0 L120 0 L120 60 Z" fill="currentColor"/>
                <path d="M0 90 A30 30 0 0 1 60 90 L60 120 L0 120 Z" fill="currentColor"/>
                <circle cx="92" cy="80" r="8" fill="currentColor"/>
                <path d="M78 118 A26 26 0 0 1 78 66" fill="none" stroke="currentColor" stroke-width="11"/>
            </pattern>
        </defs>
    </svg>

    @include('partials.header')

    <main>
        <section class="services-hero on-red">
            <div class="wrap services-hero-inner">
                <nav class="layanan-crumb" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}">Beranda</a>
                    <span aria-hidden="true">›</span>
                    <span>Layanan</span>
                </nav>
                <p class="eyebrow">Layanan &amp; Keunggulan HERVENT</p>
                <h1 class="h1">Layanan Souvenir Custom &amp; 10 alasan order di <span class="hl">HERVENT.</span></h1>
                <p class="lede">Dari konsultasi sampai barang diterima di seluruh Indonesia, kami menjaga setiap proses pengadaan seminar kit, corporate gift, dan merchandise perusahaan agar berjalan mudah, jelas, dan dapat dipertanggungjawabkan.</p>
            </div>
        </section>

        @if(isset($services) && $services->isNotEmpty())
        <section class="layanan-hub-sec" id="kategori-layanan">
            <div class="wrap">
                <div class="services-heading">
                    <div>
                        <p class="eyebrow">Kategori Layanan Utama</p>
                        <h2 class="h2">Pilih Layanan <span class="hl">HERVENT</span> Sesuai Kebutuhan</h2>
                    </div>
                    <p class="lede">Akses langsung informasi paket, kisaran harga, portofolio produksi, serta panduan pengiriman ke berbagai kota di Indonesia.</p>
                </div>

                <div class="layanan-svc-grid">
                    @foreach($services as $svc)
                        <a class="layanan-svc-card" href="{{ route('local.service.index', $svc['slug']) }}">
                            <div>
                                <span class="layanan-svc-tag">{{ $svc['short_name'] }}</span>
                                <h3>{{ $svc['name'] }}</h3>
                                <p>{{ $svc['hero_subtitle'] }}</p>
                            </div>
                            <div class="layanan-svc-meta">
                                <strong>{{ $svc['spec_price'] }}</strong>
                                <span>{{ $svc['spec_moq'] }} · {{ $svc['spec_lead'] }}</span>
                                <span class="layanan-svc-links">Lihat layanan &amp; area <span aria-hidden="true">→</span></span>
                            </div>
                        </a>
                    @endforeach
                </div>

                @if(isset($regions) && $regions->isNotEmpty())
                <div class="layanan-area-box" id="area-layanan">
                    <div class="layanan-area-head">
                        <div>
                            <p class="eyebrow">Jangkauan Pengiriman Seluruh Indonesia</p>
                            <h3>Layanan Per Kota &amp; Wilayah</h3>
                        </div>
                        <p>Diproduksi langsung dari workshop Bandung dengan pengiriman terjadwal ke kota tujuan acara Anda. Pilih kategori layanan di kota berikut:</p>
                    </div>

                    <div class="layanan-city-groups">
                        @foreach($services as $svc)
                            <div class="layanan-city-group">
                                <h4>{{ $svc['name'] }}</h4>
                                <div class="layanan-city-pills">
                                    @foreach($regions as $reg)
                                        <a class="layanan-city-pill" href="{{ route('local.service.region', [$svc['slug'], $reg['slug']]) }}">
                                            {{ $svc['short_name'] }} {{ $reg['name'] }}
                                        </a>
                                    @endforeach
                                    <a class="layanan-city-pill" href="{{ route('local.service.index', $svc['slug']) }}" style="border-color:#B81A1F;color:#B81A1F">
                                        Semua Area →
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </section>
        @endif

        <section class="s services-reasons" id="keunggulan">
            <div class="wrap">
                <div class="services-heading">
                    <div>
                        <p class="eyebrow">Kenapa HERVENT?</p>
                        <h2 class="h2">Lebih tenang memilih <span class="hl">vendor.</span></h2>
                    </div>
                    <p class="lede">Kami hadir dengan layanan yang membantu Anda bekerja lebih cepat dan memberikan hasil yang bisa dibanggakan.</p>
                </div>

                <div class="service-reason-grid">
                    <article class="service-reason-card">
                        <div class="service-reason-image"><img src="{{ asset('images/Icons/Supergraphic Hervent - Religius.png') }}" alt="Ilustrasi garansi berkualitas" loading="lazy"></div>
                        <div><span class="service-number">01</span><h3>Garansi Berkualitas</h3><p>Jika ada barang yang rusak atau cacat ketika diterima, akan kami ganti dan biaya kirim barang rusak menjadi tanggung jawab kami.</p></div>
                    </article>
                    <article class="service-reason-card">
                        <div class="service-reason-image"><img src="{{ asset('images/Icons/Supergraphic Hervent - Integrity.png') }}" alt="Ilustrasi garansi hingga seumur hidup" loading="lazy"></div>
                        <div><span class="service-number">02</span><h3>Garansi Hingga Seumur Hidup</h3><p>HERVENT memberikan masa klaim garansi yang panjang. Untuk produk tertentu, masa garansi tersedia hingga seumur hidup.</p></div>
                    </article>
                    <article class="service-reason-card">
                        <div class="service-reason-image"><img src="{{ asset('images/Icons/Supergraphic Hervent - Happiness.png') }}" alt="Ilustrasi garansi harga terbaik" loading="lazy"></div>
                        <div><span class="service-number">03</span><h3>Garansi Harga Terbaik</h3><p>Kami berikan Garansi Harga Terbaik. Silakan berdiskusi dengan Project Manager kami untuk mendapatkan penawaran terbaik.</p></div>
                    </article>
                    <article class="service-reason-card">
                        <div class="service-reason-image"><img src="{{ asset('images/Icons/Supergraphic Hervent - Commitment.png') }}" alt="Ilustrasi proses order mudah dan cepat" loading="lazy"></div>
                        <div><span class="service-number">04</span><h3>Proses Order Mudah dan Cepat</h3><p>Order dapat dilakukan via WhatsApp, email, telepon, meeting offline, Zoom, atau Google Meet bersama tim Marketing &amp; Kreatif kami.</p></div>
                    </article>
                    <article class="service-reason-card">
                        <div class="service-reason-image"><img src="{{ asset('images/Icons/Supergraphic Hervent - Commitment.png') }}" alt="Ilustrasi produksi kapasitas besar dan cepat" loading="lazy"></div>
                        <div><span class="service-number">05</span><h3>Produksi Kapasitas Besar &amp; Cepat</h3><p>Kapasitas produksi mencapai ratusan ribu item per bulan. Produksi cepat dengan tetap menjaga kualitas produk.</p></div>
                    </article>
                    <article class="service-reason-card">
                        <div class="service-reason-image"><img src="{{ asset('images/Icons/Supergraphic Hervent - Happiness.png') }}" alt="Ilustrasi gratis jasa desain" loading="lazy"></div>
                        <div><span class="service-number">06</span><h3>Gratis Jasa Desain</h3><p>Belum punya desain? Tim desainer profesional kami akan membantu Anda mendapatkan desain yang terbaik.</p></div>
                    </article>
                    <article class="service-reason-card">
                        <div class="service-reason-image"><img src="{{ asset('images/Icons/Supergraphic Hervent - Integrity.png') }}" alt="Ilustrasi tim profesional dan berpengalaman" loading="lazy"></div>
                        <div><span class="service-number">07</span><h3>Tim Profesional &amp; Berpengalaman</h3><p>Tim profesional dengan pengalaman lebih dari 5 tahun siap memberikan hasil terbaik, dari pemesanan, produksi, finishing, hingga pengiriman.</p></div>
                    </article>
                    <article class="service-reason-card">
                        <div class="service-reason-image"><img src="{{ asset('images/Icons/Supergraphic Hervent - Religius.png') }}" alt="Ilustrasi legalitas resmi berbadan hukum" loading="lazy"></div>
                        <div><span class="service-number">08</span><h3>Legalitas Resmi Berbadan Hukum</h3><p>Kami memiliki legalitas resmi berbadan hukum CV. USAHA SOLUSI BANGSA INDONESIA dan melayani transaksi dengan faktur pajak PPN.</p></div>
                    </article>
                </div>
            </div>
        </section>
    </main>

    @include('partials.footer')
</body>
</html>
