@php
  $clientLogos = [
    'img-aca5dc7ff6ae.png',
    'img-5f4b3db383b4.png',
    'img-b2201f480340.png',
    'img-8b2ee88e0488.png',
    'img-5bc9ca2db553.png',
    'img-554b25536d82.png',
    'img-0484167d45fe.png',
    'img-11856a4b7acd.png',
    'img-39fac05edcf2.png',
    'img-8f661c0bdaea.png',
    'img-713fb404feed.png',
    'img-c252bffb532a.png',
  ];
  $rowA = array_merge($clientLogos, $clientLogos);
  $rowBBase = array_merge(array_slice($clientLogos, 6), array_slice($clientLogos, 0, 6));
  $rowB = array_merge($rowBBase, $rowBBase);
@endphp
<section class="lg" aria-label="Klien HERVENT">
  <div class="w">
    <h4>Dipercaya 10.000+ customer perusahaan, BUMN, dan instansi</h4>
  </div>
  <div class="lg-marquee">
    <div class="lg-rail a">
      @foreach($rowA as $logo)
        <div class="lg-slot"><img src="{{ asset('images/lp-2026/' . $logo) }}" alt="Klien HERVENT" loading="lazy"></div>
      @endforeach
    </div>
    <div class="lg-rail b" aria-hidden="true">
      @foreach($rowB as $logo)
        <div class="lg-slot"><img src="{{ asset('images/lp-2026/' . $logo) }}" alt="" loading="lazy"></div>
      @endforeach
    </div>
  </div>
</section>
