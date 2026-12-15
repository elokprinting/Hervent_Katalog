@php
  $codeClean = trim($promoCode ?? '', '[]');
  $floatText = ($promoCode ?? '') . ' Halo HERVENT, saya ingin konsultasi ' . ($waTopic ?? 'kebutuhan souvenir perusahaan') . '. Mohon info penawaran dan katalognya.';
@endphp
<a class="pc-float-wa"
   href="https://wa.me/62811367905?text={{ urlencode($floatText) }}"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Ingin Penawaran Terbaik? Chat Whatsapp"
   data-open-wa-modal
   @if(!empty($waProduct)) data-product="{{ $waProduct }}" @endif
   @if($codeClean !== '') data-promo-code="{{ $codeClean }}" @endif>
  <span class="pc-float-wa-bubble"><span>Ingin Penawaran Terbaik?</span><strong>Chat Whatsapp</strong></span>
  <span class="pc-float-wa-icon" aria-hidden="true">
    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.5a9.5 9.5 0 0 0-8.2 14.3L2.5 21.5l4.8-1.3A9.5 9.5 0 1 0 12 2.5zm0 1.8a7.7 7.7 0 1 1-4 14.3l-.3-.2-2.8.8.8-2.7-.2-.3A7.7 7.7 0 0 1 12 4.3zM8.6 7.6c-.2 0-.5.1-.7.4-.3.3-1 1-1 2.4s1 2.8 1.2 3c.1.2 2 3.1 4.9 4.3 2.4 1 2.9.8 3.4.7.5-.1 1.7-.7 1.9-1.4.2-.7.2-1.2.2-1.4l-.5-.3-1.9-.9c-.3-.1-.5-.1-.7.1l-.9 1.1c-.2.2-.3.2-.6.1-.3-.2-1.2-.4-2.3-1.4-.9-.8-1.4-1.7-1.6-2-.2-.3 0-.5.1-.6l.4-.5.3-.5v-.5l-.9-2.1c-.2-.5-.4-.5-.6-.5z"/></svg>
  </span>
</a>
@include('partials.whatsapp-banner-modal', ['interceptAllWa' => true, 'preservePageCode' => true])
