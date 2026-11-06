@props(['type' => null, 'format' => 'auto', 'adSlot' => null, 'class' => ''])
@php
$publisherId = config('services.adsense.publisher_id') ?: 'ca-pub-5616961797801657';
$resolvedSlot = $adSlot ?: ($type
    ? (config("services.adsense.slot_{$type}") ?: config('services.adsense.slot_id'))
    : config('services.adsense.slot_id'));
$resolvedSlot = (is_string($resolvedSlot) && trim($resolvedSlot) !== '') ? trim($resolvedSlot) : '4457701474';
$publisherIsValid = is_string($publisherId)
    && preg_match('/^ca-pub-\d{16}$/', $publisherId) === 1;
$slotIsValid = is_string($resolvedSlot)
    && preg_match('/^\d{10}$/', $resolvedSlot) === 1
    && $resolvedSlot !== '0000000000';
$minHeight = match($type) {
    'above_fold', 'slot_1'          => '250px',
    'in_content', 'slot_2'          => '250px',
    'post_read', 'below_content', 'slot_3' => '280px',
    'sidebar', 'sticky_sidebar', 'slot_4'  => '600px',
    'in_feed'                       => '250px',
    default                         => '250px',
};
$isLazy = in_array($type, ['in_content', 'slot_2', 'post_read', 'below_content', 'slot_3', 'in_feed']);
$isSidebar = in_array($type, ['sidebar', 'sticky_sidebar', 'slot_4']);
@endphp

@if($publisherIsValid && $slotIsValid)
@if($isSidebar)
<style>
.ad-slot-sidebar-desktop { display: none !important; }
@media (min-width: 1024px) {
    .ad-slot-sidebar-desktop { display: block !important; }
}
</style>
@endif
<div class="ad-container ad-block-{{ $type ?? 'default' }} {{ $class }} {{ $isSidebar ? 'ad-slot-sidebar-desktop' : '' }}"
     style="margin:24px auto;text-align:center;min-height:{{ $minHeight }};contain:layout style;width:100%;max-width:{{ $isSidebar ? '300px' : '100%' }}"
     aria-label="Advertisement">
    <div style="font-size:10px;color:#9ca3af;text-transform:uppercase;letter-spacing:1px;font-family:monospace;text-align:center;margin-bottom:6px">Iklan</div>
    <ins class="adsbygoogle {{ $isSidebar ? 'ad-slot-sidebar-desktop' : '' }}"
         style="display:block;min-height:{{ $minHeight }};{{ $isSidebar ? 'width:300px;margin:0 auto;' : '' }}"
         data-ad-client="{{ $publisherId }}"
         data-ad-slot="{{ $resolvedSlot }}"
         data-ad-format="{{ $isSidebar ? 'auto' : $format }}"
         data-full-width-responsive="{{ $isSidebar ? 'false' : 'true' }}"
         @if($isLazy) data-ad-lazy="true" @endif></ins>
    @if(!$isLazy)
        @if($isSidebar)
        {{-- Pola Resmi Google: CSS media query display:none pada <ins> + JS idempotent guard (cegah double-push & dukung resize/rotasi) --}}
        <script>
        (function() {
            var sidebarAdInitialized = false;
            function tryInitSidebarAd() {
                if (sidebarAdInitialized) return;
                if (window.innerWidth >= 1024) {
                    try {
                        (adsbygoogle = window.adsbygoogle || []).push({});
                        sidebarAdInitialized = true;
                        window.__m2bSidebarAdInits = (window.__m2bSidebarAdInits || 0) + 1;
                    } catch (e) {
                        console.warn('[AdSense Sidebar Init Error]', e);
                    }
                }
            }
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', tryInitSidebarAd);
            } else {
                tryInitSidebarAd();
            }
            window.addEventListener('resize', tryInitSidebarAd, { passive: true });
            window.addEventListener('orientationchange', tryInitSidebarAd, { passive: true });
        })();
        </script>
        @else
        <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
        @endif
    @endif
</div>
@elseif(config('app.env') !== 'production')
<div style="margin:24px 0;padding:18px;background:repeating-linear-gradient(45deg,#f0ede8,#f0ede8 10px,#fff 10px,#fff 20px);border:1px dashed #ccc;border-radius:8px;text-align:center">
    <span style="font-size:11px;color:#aaa;font-weight:600;text-transform:uppercase;letter-spacing:1px">AdSense [{{ $type ?? 'default' }}] — konfigurasi slot tidak valid</span>
</div>
@endif
