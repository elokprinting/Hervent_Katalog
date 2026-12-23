<header class="nav">
  <div class="wrap">
    <div class="nav-in">
      <a class="logo" href="{{ route('home') }}" aria-label="USAHA SOLUSI BANGSA INDONESIA beranda">
        <img src="{{ asset('images/Logo Landscape.png') }}" alt="USAHA SOLUSI BANGSA INDONESIA" style="height: 42px; width: auto;">
      </a>
      <nav class="menu" aria-label="Navigasi utama">
        <a href="{{ route('giftsets.index') }}">{{ __('messages.header.giftset_package') }}</a>
        <div class="nav-item has-mega">
          <a href="{{ route('products.index') }}" style="cursor:pointer">{{ __('messages.header.products') }} <svg class="nav-chevron" viewBox="0 0 12 8" aria-hidden="true"><path d="M1 1l5 5 5-5"/></svg></a>
          <div class="mega-wrap">
            <div class="mega-inner-box">
              
              @php
                $productMenuCategories = [
                  [
                    'label' => 'Apparel & Lifestyle',
                    'items' => [
                      ['label' => 'Baseball Hat', 'category' => 'baseball-hat', 'icon' => 'shirt'],
                      ['label' => 'Jacket', 'category' => 'jacket', 'icon' => 'shirt'],
                      ['label' => 'Polo Shirt', 'category' => 'polo-shirt', 'icon' => 'shirt'],
                      ['label' => 'T-Shirt', 'category' => 't-shirt', 'icon' => 'shirt'],
                      ['label' => 'Umbrella', 'category' => 'umbrella', 'icon' => 'umbrella'],
                    ],
                  ],
                  [
                    'label' => 'Bags & Pouch',
                    'items' => [
                      ['label' => 'Backpack', 'category' => 'backpack', 'icon' => 'shopping-bag'],
                      ['label' => 'Pouch', 'category' => 'pouch', 'icon' => 'shopping-bag'],
                      ['label' => 'Sling Bag', 'category' => 'sling-bag', 'icon' => 'shopping-bag'],
                      ['label' => 'Tote Bag', 'category' => 'tote-bag', 'icon' => 'shopping-bag'],
                      ['label' => 'Waist Bag', 'category' => 'waist-bag', 'icon' => 'shopping-bag'],
                    ],
                  ],
                  [
                    'label' => 'Drinkware & Dining',
                    'items' => [
                      ['label' => 'Lunch Box', 'category' => 'lunch-box', 'icon' => 'utensils'],
                      ['label' => 'Tumbler', 'category' => 'tumbler', 'icon' => 'cup-soda'],
                    ],
                  ],
                  [
                    'label' => 'Gift Sets',
                    'items' => [
                      ['label' => 'Ethnic Echo', 'category' => 'ethnic-echo', 'icon' => 'gift'],
                      ['label' => 'Supreme Spectra', 'category' => 'supreme-spectra', 'icon' => 'gift'],
                      ['label' => 'Synergi Seminar Package', 'category' => 'synergi-seminar-package', 'icon' => 'gift'],
                    ],
                  ],
                  [
                    'label' => 'Office & Stationery',
                    'items' => [
                      ['label' => 'Agenda Custom', 'category' => 'agenda-custom', 'icon' => 'notebook'],
                      ['label' => 'Card Holder', 'category' => 'card-holder', 'icon' => 'credit-card'],
                      ['label' => 'Desk Calendar', 'category' => 'desk-calendar', 'icon' => 'calendar'],
                      ['label' => 'Pen Pinnacle', 'category' => 'pen-pinnacle', 'icon' => 'pencil'],
                      ['label' => 'Table Clock', 'category' => 'table-clock', 'icon' => 'alarm-clock'],
                    ],
                  ],
                  [
                    'label' => 'Tech & Gadgets',
                    'items' => [
                      ['label' => 'Bluetooth Speaker', 'category' => 'bluetooth-speaker', 'icon' => 'speaker'],
                      ['label' => 'Flashdrive', 'category' => 'flashdrive', 'icon' => 'save'],
                      ['label' => 'Mouse', 'category' => 'mouse', 'icon' => 'mouse'],
                      ['label' => 'Powerbank', 'category' => 'powerbank', 'icon' => 'battery-charging'],
                      ['label' => 'Travel Adaptor', 'category' => 'travel-adaptor', 'icon' => 'plug'],
                    ],
                  ],
                ];
              @endphp

              {{-- Kategori momen --}}
              <div class="mega-top-section">
                <div class="mega-section-title">Solusi untuk setiap momen</div>
                <div class="mega-moment-row">
                  @foreach([
                    ['label' => 'Corporate Gift', 'category' => 'onboarding-karyawan', 'icon' => 'gift'],
                    ['label' => 'Seminar & Training', 'category' => 'seminar-training', 'icon' => 'briefcase'],
                    ['label' => 'Gathering & Anniversary', 'category' => 'gathering-anniversary', 'icon' => 'sparkles'],
                    ['label' => 'Client Appreciation', 'category' => 'apresiasi-klien-vip', 'icon' => 'crown'],
                    ['label' => 'Events & Exhibition', 'category' => 'event-pameran', 'icon' => 'layout-grid'],
                    ['label' => 'Holiday & Hampers', 'category' => 'holidays-hampers', 'icon' => 'gift'],
                  ] as $moment)
                    <a href="{{ route('products.category', $moment['category']) }}" class="mega-moment-item">
                      <i data-lucide="{{ $moment['icon'] }}" class="m-ic"></i>
                      <span>{{ $moment['label'] }}</span>
                    </a>
                  @endforeach
                </div>
              </div>

              {{-- Jenis produk --}}
              <div class="mega-bottom-section">
                <div class="mega-cat-row">
                  @foreach($productMenuCategories as $menuCategory)
                  <div class="mega-cat-hover-item">
                    <div class="mega-cat-head">{{ $menuCategory['label'] }} <svg viewBox="0 0 12 8" class="cat-arrow"><path d="M1 1l5 5 5-5"/></svg></div>
                    <div class="mega-cat-dropdown">
                      @foreach($menuCategory['items'] as $item)
                        <a href="{{ route('products.category', $item['category']) }}" class="m-link"><i data-lucide="{{ $item['icon'] }}" class="m-ic"></i><span>{{ $item['label'] }}</span></a>
                      @endforeach
                    </div>
                  </div>
                  @endforeach
                </div>
              </div>

            </div>
          </div>
        </div>
        <a href="{{ route('services') }}">{{ __('messages.header.services') }}</a>
        <a href="{{ route('portfolio') }}">{{ __('messages.header.portfolios') }}</a>
        <a href="{{ route('about') }}">{{ __('messages.header.about') }}</a>
        <a href="{{ route('blog.index') }}">{{ __('messages.header.blog') }}</a>
        <div class="nav-item has-dropdown">
          <button style="cursor:pointer">ID / EN <svg viewBox="0 0 12 8"><path d="M1 1l5 5 5-5"/></svg></button>
          <div class="dropdown-wrap">
             <div class="dropdown">
               <a href="{{ route('lang.switch', 'id') }}" data-lang-btn="id">ID - Indonesia</a>
               <a href="{{ route('lang.switch', 'en') }}" data-lang-btn="en">EN - English</a>
             </div>
          </div>
        </div>
      </nav>
      <div class="nav-cta">
        <a class="btn b-red" href="https://wa.me/62811367905" target="_blank" rel="noopener" style="border-radius:15px;padding:0.6rem 1.4rem;">{{ __('messages.header.free_consultation') }} <svg style="width:15px;height:16px;fill:currentColor;display:inline-block;margin-left:4px;vertical-align:-3px;" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.086 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg></a>
      </div>
      <button class="burger" id="burger" aria-expanded="false" aria-controls="drawer" aria-label="Buka menu"><i></i></button>
    </div>

    <!-- Drawer -->
    <div class="drawer" id="drawer">
      <a href="{{ route('giftsets.index') }}">{{ __('messages.header.giftset_package') }}</a>
      <a href="{{ route('products.index') }}">{{ __('messages.header.products') }}</a>
      <a href="{{ route('services') }}">{{ __('messages.header.services') }}</a>
      <a href="{{ route('portfolio') }}">{{ __('messages.header.portfolios') }}</a>
      <a href="{{ route('about') }}">{{ __('messages.header.about') }}</a>
      <a href="{{ route('blog.index') }}">{{ __('messages.header.blog') }}</a>
      <div class="drawer-lang" aria-label="Pilih bahasa">
        <a href="{{ route('lang.switch', 'id') }}" data-lang-btn="id">ID - Indonesia</a>
        <a href="{{ route('lang.switch', 'en') }}" data-lang-btn="en">EN - English</a>
      </div>
      <a class="btn b-red" href="https://wa.me/62811367905" target="_blank" rel="noopener">{{ __('messages.header.free_consultation') }}</a>
    </div>
  </div>
</header>

<style>
  a.whatsapp-promo {
    position: fixed;
    right: max(24px, env(safe-area-inset-right));
    bottom: max(24px, env(safe-area-inset-bottom));
    z-index: 110;
    display: inline-flex;
    align-items: center;
    gap: 14px;
    color: #ffffff;
    text-decoration: none;
    filter: none;
  }
  a.whatsapp-promo .whatsapp-promo-copy {
    display: grid;
    gap: 2px;
    padding: 12px 20px;
    border-radius: 16px;
    background: #ffffff;
    border: 1px solid rgba(0, 0, 0, .06);
    box-shadow: 0 10px 26px rgba(0, 0, 0, .15);
    color: #374151;
    font: 400 14.5px/1.25 var(--f-body, 'Plus Jakarta Sans', sans-serif);
    text-align: left;
    white-space: nowrap;
    transition: transform .18s ease, box-shadow .18s ease;
  }
  a.whatsapp-promo .whatsapp-promo-copy strong {
    color: #1f2937;
    font: 800 16px/1.2 var(--f-head, 'Plus Jakarta Sans', sans-serif);
  }
  a.whatsapp-promo .whatsapp-promo-mobile-text {
    display: none;
  }
  a.whatsapp-promo .whatsapp-promo-icon {
    display: grid;
    place-items: center;
    width: 60px;
    height: 60px;
    flex: 0 0 60px;
    border: 0;
    border-radius: 50%;
    background: #25d366;
    color: #ffffff;
    box-shadow: 0 10px 26px rgba(37, 211, 102, .4);
    transition: transform .18s ease, background .18s ease, box-shadow .18s ease;
  }
  a.whatsapp-promo .whatsapp-promo-icon svg {
    width: 32px;
    height: 32px;
    fill: currentColor;
  }
  a.whatsapp-promo:hover .whatsapp-promo-copy {
    transform: translateX(-2px);
    box-shadow: 0 14px 30px rgba(0, 0, 0, .18);
  }
  a.whatsapp-promo:hover .whatsapp-promo-icon,
  a.whatsapp-promo:focus-visible .whatsapp-promo-icon {
    background: #1ebd5b;
    transform: scale(1.05);
  }
  @media (max-width: 640px) {
    a.whatsapp-promo {
      right: max(12px, env(safe-area-inset-right));
      bottom: max(12px, env(safe-area-inset-bottom));
      gap: 8px;
      flex-direction: row-reverse;
      padding: 10px 16px;
      border-radius: 999px;
      background: #25d366;
      border: 2px solid rgba(255, 255, 255, .9);
      box-shadow: 0 10px 24px rgba(22, 163, 74, .4);
    }
    a.whatsapp-promo .whatsapp-promo-copy {
      display: none;
    }
    a.whatsapp-promo .whatsapp-promo-mobile-text {
      display: inline;
      color: #ffffff;
      font: 700 13.5px/1 var(--f-head, 'Plus Jakarta Sans', sans-serif);
      white-space: nowrap;
    }
    a.whatsapp-promo .whatsapp-promo-icon {
      width: 22px;
      height: 22px;
      flex: 0 0 22px;
      background: transparent;
      box-shadow: none;
    }
    a.whatsapp-promo .whatsapp-promo-icon svg {
      width: 22px;
      height: 22px;
    }
    a.whatsapp-promo:hover .whatsapp-promo-icon,
    a.whatsapp-promo:focus-visible .whatsapp-promo-icon {
      background: transparent;
      transform: none;
    }
  }
</style>

<a class="whatsapp-promo" href="https://wa.me/62811367905" target="_blank" rel="noopener noreferrer" aria-label="Ingin Penawaran Terbaik? Chat Whatsapp" title="Chat Whatsapp" data-open-wa-modal>
  <span class="whatsapp-promo-copy">
    <span>Ingin Penawaran Terbaik?</span>
    <strong>Chat Whatsapp</strong>
  </span>
  <span class="whatsapp-promo-mobile-text" aria-hidden="true">Chat WA Sekarang</span>
  <span class="whatsapp-promo-icon" aria-hidden="true">
    <svg viewBox="0 0 24 24" focusable="false">
      <path d="M20.5 3.5A11.8 11.8 0 0 0 12.1 0C5.5 0 .2 5.3.2 11.9c0 2.1.5 4.1 1.6 5.9L.1 24l6.3-1.7a11.9 11.9 0 0 0 5.7 1.4h.1c6.5 0 11.8-5.3 11.8-11.9a11.8 11.8 0 0 0-3.5-8.3zM12.1 21.7h-.1a9.8 9.8 0 0 1-5-1.4l-.4-.2-3.7 1 1-3.6-.2-.4a9.9 9.9 0 0 1-1.5-5.2c0-5.5 4.4-9.9 9.9-9.9 2.6 0 5.1 1 7 2.9a9.8 9.8 0 0 1 2.9 7c0 5.4-4.4 9.8-9.9 9.8zM17.5 14.5c-.3-.1-1.8-.9-2.1-1-.3-.1-.5-.1-.7.2-.2.3-.8 1-.9 1.2-.2.2-.3.2-.6.1-1.7-.9-2.8-1.6-3.9-3.5-.3-.5.3-.5.8-1.7.1-.2.1-.4 0-.5-.1-.1-.7-1.6-.9-2.2-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.5s1.1 2.9 1.2 3.1c.2.2 2.1 3.2 5.1 4.5.7.3 1.3.5 1.7.6.7.2 1.4.2 1.9.1.6-.1 1.8-.7 2-1.4.3-.7.3-1.3.2-1.4-.1-.1-.3-.2-.6-.3z"/>
    </svg>
  </span>
</a>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    var host = window.location.hostname;
    var path = window.location.pathname;
    var message = 'Halo USAHA SOLUSI BANGSA INDONESIA, saya ingin konsultasi mengenai kebutuhan souvenir/custom merchandise.';

    if (host === 'seminar.hervent.co.id') {
      message = '[HS] Halo USAHA SOLUSI BANGSA INDONESIA, saya ingin konsultasi seminar kit untuk acara saya.';
    } else if (host === 'gift.hervent.co.id') {
      message = '[HG] Halo USAHA SOLUSI BANGSA INDONESIA, saya ingin konsultasi corporate gift untuk perusahaan saya.';
    } else if (path.indexOf('/product/') === 0 || path.indexOf('/produk/') === 0) {
      message = 'Halo USAHA SOLUSI BANGSA INDONESIA, saya ingin konsultasi produk custom untuk kebutuhan perusahaan saya.';
    } else if (path === '/gift-sets-packages') {
      message = 'Halo USAHA SOLUSI BANGSA INDONESIA, saya ingin konsultasi paket gift set untuk kebutuhan perusahaan saya.';
    }

    document.querySelectorAll('a[href="https://wa.me/62811367905"]').forEach(function (link) {
      link.href = 'https://wa.me/62811367905?text=' + encodeURIComponent(message);
    });
  });
</script>
