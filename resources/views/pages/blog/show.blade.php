@extends('layouts.app')

@section('og_image', $post->featured_image_url)

@section('og_type', 'article')
@section('head')
<meta property="article:published_time" content="{{ $post->published_at?->toISOString() }}">
<meta property="article:modified_time" content="{{ $post->updated_at?->toISOString() }}">
@if($post->category)<meta property="article:section" content="{{ $post->category }}">@endif
<meta property="article:author" content="PT. Mora Multi Berkah (M2B)">
@php
  $keywords = $post->tags ? implode(', ', (array)json_decode($post->tags)) : ($post->category ?: 'ekspor, impor, logistik, bea cukai');
@endphp
<meta name="keywords" content="{{ $keywords }}">
<style>
.prose-m2b{line-height:1.9;font-size:16px;color:#333}
.prose-m2b h1,.prose-m2b h2,.prose-m2b h3,.prose-m2b h4{font-family:Syne,sans-serif;font-weight:800;color:#0f0f14;margin-top:2em;margin-bottom:.6em;line-height:1.3;letter-spacing:-0.4px}
.prose-m2b h2{font-size:22px;border-bottom:2px solid #f0ede8;padding-bottom:10px}
.prose-m2b h3{font-size:18px;color:#1e3a5f}
.prose-m2b h4{font-size:16px;color:#1e3a5f}
.prose-m2b p{margin-bottom:1.25em}
.prose-m2b ul,.prose-m2b ol{padding-left:1.6em;margin-bottom:1.25em}
.prose-m2b ul{list-style:disc}
.prose-m2b ol{list-style:decimal}
.prose-m2b li{margin-bottom:.5em;line-height:1.8}
.prose-m2b strong{font-weight:700;color:#0f0f14}
.prose-m2b em{font-style:italic;color:#555}
.prose-m2b a{color:#1e3a5f;font-weight:600;text-decoration:underline;text-underline-offset:3px}
.prose-m2b a:hover{color:#2a5298}
.prose-m2b img{max-width:100%;height:auto;border-radius:10px;margin:20px auto;display:block;box-shadow:0 4px 20px rgba(0,0,0,0.1)}
.prose-m2b figure{margin:24px 0;text-align:center}
.prose-m2b figcaption{font-size:13px;color:#999;margin-top:8px;font-style:italic}
.prose-m2b blockquote{border-left:4px solid #1e3a5f;padding:16px 20px;margin:24px 0;background:#f7f5f0;border-radius:0 10px 10px 0;font-style:italic;color:#555;font-size:15px}
.prose-m2b hr,.prose-m2b .wp-block-separator{border:none;border-top:2px solid #f0ede8;margin:2em 0}
.prose-m2b table{width:100%;border-collapse:collapse;margin:24px 0;font-size:14px;border-radius:10px;overflow:hidden;border:1px solid #e5e2dc}
.prose-m2b th{background:#1e3a5f;color:#fff;padding:12px 16px;text-align:left;font-family:Syne;font-weight:700;font-size:13px}
.prose-m2b td{padding:11px 16px;border-bottom:1px solid #f0ede8;color:#444}
.prose-m2b tr:last-child td{border-bottom:none}
.prose-m2b tr:nth-child(even) td{background:#fafaf8}
.prose-m2b pre{background:#0f0f14;color:#e5e5e5;padding:20px 24px;border-radius:10px;overflow-x:auto;font-size:13px;margin:20px 0;line-height:1.7}
.prose-m2b code{background:#f0ede8;padding:2px 6px;border-radius:4px;font-size:13px;color:#1e3a5f;font-weight:600}
.prose-m2b pre code{background:transparent;padding:0;color:inherit;font-weight:normal}
.prose-m2b .wp-block-list{list-style:disc;padding-left:1.6em}
.prose-m2b .wp-block-heading{font-family:Syne,sans-serif;font-weight:800;color:#0f0f14}
.prose-m2b .wp-block-table{margin:24px 0}
.prose-m2b .wp-block-table table{width:100%;border-collapse:collapse;border-radius:10px;overflow:hidden;border:1px solid #e5e2dc}
.prose-m2b .wp-block-table th{background:#1e3a5f;color:#fff;padding:12px 16px;text-align:left;font-weight:700}
.prose-m2b .wp-block-table td{padding:11px 16px;border-bottom:1px solid #f0ede8}
.prose-m2b .wp-block-quote{border-left:4px solid #1e3a5f;padding:16px 20px;margin:24px 0;background:#f7f5f0;border-radius:0 10px 10px 0}
.prose-m2b .wp-block-callout,.prose-m2b .wp-block-info{background:#e8f0fb;border:1px solid #c5d9f5;border-radius:10px;padding:16px 20px;margin:20px 0}
@media(max-width:768px){
  .prose-m2b{font-size:15px}
  .prose-m2b h2{font-size:19px}
  .prose-m2b h3{font-size:16px}
  .prose-m2b table{font-size:13px}
  .related-grid{grid-template-columns:1fr!important}
  .share-row{flex-direction:column!important;align-items:stretch!important}
  .share-row a{justify-content:center!important}
  .blog-article-box{padding:28px 20px!important}
  .blog-hero{padding:48px 20px 40px!important}
  .blog-hero h1{font-size:28px!important}
}
</style>
{{-- Article JSON-LD --}}
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "Article",
  "headline": "{{ addslashes($post->title) }}",
  "description": "{{ addslashes($post->meta_description) }}",
  "image": "{{ $post->featured_image_url }}",
  "datePublished": "{{ $post->published_at?->toISOString() }}",
  "dateModified": "{{ $post->updated_at?->toISOString() }}",
  "author": {"@@type":"Organization","name":"PT. Mora Multi Berkah (M2B)","url":"https://m2b.co.id"},
  "publisher": {"@@type":"Organization","name":"PT. Mora Multi Berkah (M2B)","logo":{"@@type":"ImageObject","url":"{{ asset('images/logo-m2b.png') }}"}},
  "url": "{{ url()->current() }}",
  "mainEntityOfPage": "{{ url()->current() }}"
}
</script>
{{-- BreadcrumbList JSON-LD --}}
<script type="application/ld+json">
{
  "@@context": "https://schema.org",
  "@@type": "BreadcrumbList",
  "itemListElement": [
    {"@@type":"ListItem","position":1,"name":"Beranda","item":"{{ route('home') }}"},
    {"@@type":"ListItem","position":2,"name":"Blog","item":"{{ route('blog.index') }}"},
@if($post->category)
    {"@@type":"ListItem","position":3,"name":"{{ addslashes($post->category) }}","item":"{{ route('blog.index', ['category' => $post->category]) }}"},
    {"@@type":"ListItem","position":4,"name":"{{ addslashes($post->title) }}","item":"{{ url()->current() }}"}
@else
    {"@@type":"ListItem","position":3,"name":"{{ addslashes($post->title) }}","item":"{{ url()->current() }}"}
@endif
  ]
}
</script>
@endsection

@php
    // meta_title dari CMS sering berupa keyword pendek mentah — pakai hanya bila layak jadi judul
    $seoTitle = ($post->meta_title && mb_strlen($post->meta_title) >= 35) ? $post->meta_title : $post->title;
    if (!str_contains(mb_strtolower($seoTitle), 'm2b')) $seoTitle .= ' | M2B';
@endphp
@section('title', $seoTitle)
@section('description', $post->meta_description)

@section('content')
{{-- Reading progress bar --}}
<div id="reading-progress" style="position:fixed;top:0;left:0;height:3px;background:linear-gradient(90deg,#1e3a5f,#4a9eda);width:0%;z-index:9999;transition:width .08s linear"></div>
<script>
window.addEventListener('scroll',function(){
  var el=document.getElementById('article-body');
  if(!el)return;
  var s=el.offsetTop,e=s+el.offsetHeight-window.innerHeight;
  document.getElementById('reading-progress').style.width=Math.min(100,Math.max(0,((window.scrollY-s)/(e-s))*100))+'%';
});
</script>
<div style="background:#0f0f14;padding:64px 40px 56px" class="blog-hero">
  <div style="max-width:800px;margin:0 auto">
    <a href="{{ route('blog.index') }}" style="display:inline-flex;align-items:center;gap:8px;color:#4a9eda;text-decoration:none;font-size:14px;margin-bottom:24px" x-text="$store.lang.t('← Kembali ke Blog', '← Back to Blog', '← 返回博客', '← العودة إلى المدونة')">← Kembali ke Blog</a>
    @if($post->category)
    @php
      $postCatEn = [
        'Ekspor' => 'Export',
        'Impor' => 'Import',
        'UMKM' => 'SME',
        'Bea Cukai' => 'Customs',
      ][$post->category] ?? $post->category;

      $postCatZh = [
        'Ekspor' => '出口',
        'Impor' => '进口',
        'UMKM' => '中小企业',
        'Bea Cukai' => '海关与报关',
      ][$post->category] ?? $postCatEn;

      $postCatAr = [
        'Ekspor' => 'التصدير',
        'Impor' => 'الاستيراد',
        'UMKM' => 'الشركات الصغيرة والمتوسطة',
        'Bea Cukai' => 'الجمارك',
      ][$post->category] ?? $postCatEn;
    @endphp
    <span style="display:inline-block;padding:3px 8px;border-radius:4px;background:#1e3a5f;color:#fff;font-size:10px;font-weight:700;text-transform:uppercase;margin-bottom:16px" x-text="$store.lang.t('{{ $post->category }}', '{{ $postCatEn }}', '{{ $postCatZh }}', '{{ $postCatAr }}')">{{ $post->category }}</span>
    @endif
    <h1 style="font-family:Syne;font-weight:800;font-size:40px;color:#fff;letter-spacing:-1px;margin-bottom:16px;line-height:1.2">{{ $post->title }}</h1>
    <div style="display:flex;gap:16px;font-size:13px;color:rgba(255,255,255,0.5);flex-wrap:wrap;align-items:center">
      <span>{{ $post->published_at?->format('d F Y') }}</span>
      <span>·</span>
      <span>⏱ {{ $post->reading_time }} <span x-text="$store.lang.t('menit baca', 'min read', '分钟阅读', 'دقائق قراءة')">menit baca</span></span>
    </div>
  </div>
</div>

<style>
@media (max-width: 1024px) {
  .blog-show-sidebar { display: none !important; }
  .blog-show-container { display: block !important; }
}
</style>
<section style="padding:60px 20px;background:#f7f5f0">
  <div style="max-width:1160px;margin:0 auto;display:flex;gap:36px;align-items:flex-start;" class="blog-show-container">
    <div style="flex:1;min-width:0;max-width:800px;margin:0 auto;" class="blog-article-col">
     @if($heroImage = $post->imageUrl())
    {{-- Gambar hero artikel = kandidat LCP halaman ini, jadi eager +
         fetchpriority tinggi (dulu lazy: LCP tertunda sampai JS selesai).
         Dimensi eksplisit mencegah layout shift sebelum CSS/gambar termuat. --}}
    <img src="{{ $heroImage }}" alt="{{ $post->title }}" width="1200" height="420"
         fetchpriority="high" decoding="async"
         style="width:100%;height:420px;object-fit:cover;border-radius:16px;margin-bottom:40px;box-shadow:0 12px 40px rgba(0,0,0,0.12)">
    @endif

    <div id="article-body" style="background:#fff;border-radius:16px;padding:48px;border:1px solid #e5e2dc" class="prose-m2b blog-article-box">
      <!-- google_ad_section_start -->
      @php
        // contentHtml() membuang H1 duplikat di awal body (judul yang sama
        // dengan hero) — lihat Post::contentHtml().
        $rawContent = preg_replace('/<!--.*?-->/s', '', $post->contentHtml());
        $paragraphs = explode('</p>', $rawContent);
        $total = count($paragraphs);
      @endphp
      @foreach($paragraphs as $i => $para)
        @continue(trim($para) === '')
        {!! $para !!}@if($i < $total - 1)</p>@endif
        {{-- Slot 1: Above the fold (setelah paragraf ke-2) --}}
        @if($i === 1)<x-adsense-block type="above_fold" />@endif
        {{-- Slot 2: In-article (tengah konten; 1 slot fokus agar viewability & eCPM tinggi bersama Auto Ads) --}}
        @if($total >= 7 && $i === 5)<x-adsense-block type="in_content" />@endif
      @endforeach
      <!-- google_ad_section_end -->
    </div>

    {{-- Slot 3: Post-read Display Ad (tepat setelah selesai baca artikel agar viewability tinggi) --}}
    <x-adsense-block type="post_read" />

    {{-- Kotak CTA Kontekstual EximPedia (utm_source=blog_m2b) --}}
    @include('pages.blog.partials.eximpedia-cta', ['post' => $post, 'variant' => 'inline'])

    {{-- Interactive Calculator Contextual Callout --}}
    <div style="background:linear-gradient(135deg,#0f172a 0%,#1e3a5f 100%);border-radius:14px;padding:24px 28px;margin:32px 0;color:#fff;display:flex;align-items:center;justify-content:space-between;gap:20px;flex-wrap:wrap;box-shadow:0 8px 24px rgba(15,23,42,0.12)">
      <div style="flex:1;min-width:260px">
        <div style="display:inline-flex;align-items:center;gap:6px;background:rgba(245,185,28,0.2);color:#f5b91c;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;margin-bottom:8px">
          <span>⚙️</span> FITUR INTERAKTIF
        </div>
        <div style="font-family:Syne,sans-serif;font-weight:800;font-size:18px;color:#fff;margin-bottom:4px">
          Hitung Estimasi Bea Masuk &amp; Pajak Impor Anda
        </div>
        <div style="font-size:13px;color:#cbd5e1;line-height:1.5">
          Gunakan kalkulator online resmi M2B untuk menghitung Bea Masuk, PPN 11%, dan PPh 22 secara instan.
        </div>
      </div>
      <div>
        <a href="{{ route('blog.kalkulator') }}"
           onclick="if (window.trackM2BLead) window.trackM2BLead('click_calculator_cta', 'Blog Contextual CTA', 'post_callout')"
           style="display:inline-flex;align-items:center;gap:8px;background:#f5b91c;color:#0f0f14;padding:12px 20px;border-radius:10px;font-weight:700;font-size:13.5px;text-decoration:none;white-space:nowrap;transition:transform .15s">
          <span>🧮 Buka Kalkulator Pabean</span> →
        </a>
      </div>
    </div>

    {{-- Free 30-Episode Comic Series Funnel (blog → ebook.m2b.co.id/stories.html) --}}
    <div style="background:linear-gradient(135deg,#fffbeb 0%,#fef3c7 100%);border:1.5px solid #f5b91c;border-radius:14px;padding:24px 28px;margin:24px 0;display:flex;align-items:center;justify-content:space-between;gap:20px;flex-wrap:wrap;box-shadow:0 6px 20px rgba(245,185,28,0.12)">
      <div style="flex:1;min-width:260px">
        <div style="display:inline-flex;align-items:center;gap:6px;background:#0f172a;color:#f5b91c;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:800;letter-spacing:.3px;margin-bottom:8px"
             x-text="$store.lang.t('🎬 KOMIK EDUKASI GRATIS • 30 EPISODE', '🎬 FREE EDUCATIONAL COMIC • 30 EPISODES', '🎬 免费教育漫画 • 30 集', '🎬 قصص مصورة تعليمية مجانية • ٣٠ حلقة')">
          🎬 KOMIK EDUKASI GRATIS • 30 EPISODE
        </div>
        <div style="font-family:Syne,sans-serif;font-weight:800;font-size:18px;color:#0f172a;margin-bottom:4px"
             x-text="$store.lang.t('M2B Logistics Stories: Belajar Ekspor-Impor Lewat Cerita Kasus Nyata', 'M2B Logistics Stories: Learn Export-Import Through Real Case Comics', 'M2B 物流故事：通过真实案例漫画学习进出口', 'قصص M2B اللوجستية: تعلم الاستيراد والتصدير عبر قصص واقعية')">
          M2B Logistics Stories: Belajar Ekspor-Impor Lewat Cerita Kasus Nyata
        </div>
        <div style="font-size:13px;color:#5c4813;line-height:1.55"
             x-text="$store.lang.t('Mulai dari drama demurrage di pelabuhan, HS Code meleset, hingga strategi pengeluaran barang — ringan dibaca 3 menit per episode!', 'From port demurrage drama and HS Code pitfalls to cargo release strategies — an easy 3-minute read per episode!', '从港口滞期费风波、HS 编码误区到提货策略 — 每集只需 3 分钟轻松阅读！', 'من دراما غرامات التأخير في الميناء وأخطاء رمز HS إلى استراتيجيات الإفراج عن البضائع — قراءة خفيفة في ٣ دقائق لكل حلقة!')">
          Mulai dari drama demurrage di pelabuhan, HS Code meleset, hingga strategi pengeluaran barang — ringan dibaca 3 menit per episode!
        </div>
      </div>
      <div style="display:flex;flex-direction:column;gap:8px;align-items:stretch">
        <a href="https://ebook.m2b.co.id/episode-01.html?utm_source=blog&amp;utm_medium=post_card&amp;utm_campaign=comic_stories"
           target="_blank" rel="noopener"
           onclick="if (window.trackM2BLead) window.trackM2BLead('click_comic_ep01', 'Blog Comic Funnel', 'post_card')"
           style="display:inline-flex;align-items:center;justify-content:center;gap:8px;background:#0f172a;color:#fff;padding:12px 20px;border-radius:10px;font-weight:700;font-size:13.5px;text-decoration:none;white-space:nowrap"
           x-text="$store.lang.t('🎬 Baca Episode 01 Gratis →', '🎬 Read Episode 01 Free →', '🎬 免费阅读第 01 集 →', '🎬 اقرأ الحلقة ٠١ مجاناً ←')">
          🎬 Baca Episode 01 Gratis →
        </a>
        <a href="https://ebook.m2b.co.id/stories.html?utm_source=blog&amp;utm_medium=post_card&amp;utm_campaign=comic_stories"
           target="_blank" rel="noopener"
           onclick="if (window.trackM2BLead) window.trackM2BLead('click_comic_catalog', 'Blog Comic Funnel', 'post_card')"
           style="display:inline-block;text-align:center;color:#1e3a5f;font-weight:700;font-size:12px;text-decoration:underline"
           x-text="$store.lang.t('📚 Lihat Katalog 30 Episode', '📚 View All 30 Episodes', '📚 查看全部 30 集目录', '📚 عرض قائمة الـ ٣٠ حلقة')">
          📚 Lihat Katalog 30 Episode
        </a>
      </div>
    </div>

    {{-- Social Sharing --}}
    <div style="margin-top:32px;padding:20px 28px;background:#fff;border-radius:12px;border:1px solid #e5e2dc;display:flex;align-items:center;gap:12px;flex-wrap:wrap" class="share-row">
      <span style="font-size:13px;font-weight:600;color:#555;white-space:nowrap;flex-shrink:0" x-text="$store.lang.t('Bagikan artikel ini:', 'Share this article:', '分享这篇文章：', 'شارك هذا المقال:')">Bagikan artikel ini:</span>
      <a href="https://wa.me/?text={{ urlencode($post->title . ' — ' . url()->current()) }}" target="_blank"
         onclick="if (window.trackM2BLead) window.trackM2BLead('share_whatsapp', 'Blog Share WhatsApp', 'social_share')"
         style="display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:8px;background:#25D366;color:#fff;text-decoration:none;font-weight:600;font-size:13px">💬 WhatsApp</a>
      <a href="https://twitter.com/intent/tweet?text={{ urlencode($post->title) }}&url={{ urlencode(url()->current()) }}" target="_blank" style="display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:8px;background:#000;color:#fff;text-decoration:none;font-weight:600;font-size:13px">𕪏 Twitter</a>
      <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}" target="_blank" style="display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:8px;background:#0A66C2;color:#fff;text-decoration:none;font-weight:600;font-size:13px">in LinkedIn</a>
      
      {{-- Copy Link with fully reactive languages via Alpine --}}
      <button x-data="{ copied: false }" @click="navigator.clipboard.writeText(window.location.href); copied = true; setTimeout(() => copied = false, 2000)"
        style="display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:8px;background:#f0ede8;color:#333;border:1px solid #e5e2dc;cursor:pointer;font-weight:600;font-size:13px;font-family:DM Sans"
        x-text="copied ? $store.lang.t('✅ Link disalin!', '✅ Link copied!', '✅ 链接已复制！', '✅ تم نسخ الرابط!') : $store.lang.t('🔗 Salin Link', '🔗 Copy Link', '🔗 复制链接', '🔗 نسخ الرابط')">
        🔗 Salin Link
      </button>

      <a href="{{ route('blog.index') }}" style="margin-left:auto;color:#1e3a5f;text-decoration:none;font-weight:600;font-size:14px;white-space:nowrap" x-text="$store.lang.t('← Semua Artikel', '← All Articles', '← 所有文章', '← جميع المقالات')">← Semua Artikel</a>
    </div>

    {{-- Ebook CTA — produk berbayar (funnel blog → ebook), pembaca paling hangat di sini --}}
    <x-ebook-cta source="post" />

    <div style="margin-top:16px;text-align:center">
      <a :href="'https://wa.me/6281263027818?text=' + encodeURIComponent($store.lang.t(
        'Halo M2B, saya punya pertanyaan seputar artikel: {{ $post->title }}',
        'Hello M2B, I have a question about the article: {{ $post->title }}',
        '您好 M2B，我关于这篇文章有一个问题：{{ $post->title }}',
        'مرحباً M2B، لدي سؤال حول المقال: {{ $post->title }}'
      ))" target="_blank"
         onclick="if (window.trackM2BLead) window.trackM2BLead('click_whatsapp', 'Blog Post Consultation', 'post_consultation')"
         style="display:inline-flex;align-items:center;gap:8px;padding:10px 20px;border-radius:8px;background:#25D366;color:#fff;text-decoration:none;font-weight:600;font-size:13px"
         x-text="$store.lang.t('💬 Ada pertanyaan seputar artikel ini? Chat kami', '💬 Have questions about this article? Chat with us', '💬 对这篇文章有疑问？联系我们', '💬 لديك أسئلة حول هذا المقال؟ تواصل معنا')">
         💬 Ada pertanyaan seputar artikel ini? Chat kami
      </a>
    </div>

    @if($related->count() > 0)
    <div style="margin-top:56px">
      <h3 style="font-family:Syne;font-weight:800;font-size:22px;margin-bottom:24px" x-text="$store.lang.t('Artikel Terkait', 'Related Articles', '相关文章', 'مقالات ذات صلة')">Artikel Terkait</h3>
      <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px" class="related-grid">
        @foreach($related as $r)
        <a href="{{ route('blog.show', $r->slug) }}" style="text-decoration:none;border-radius:10px;overflow:hidden;border:1px solid #e5e2dc;background:#fff;transition:box-shadow .2s" onmouseover="this.style.boxShadow='0 6px 20px rgba(0,0,0,0.08)'" onmouseout="this.style.boxShadow='none'">
          @php $rImage = $r->imageUrl(); @endphp
          @if($rImage)
          {{-- Gambar kartu = <img> (bukan background-image) supaya masuk Google
               Images: thumbnail CSS tidak pernah diindeks crawler gambar. --}}
          <img src="{{ $rImage }}" alt="{{ $r->title }}" width="400" height="140" loading="lazy" decoding="async"
               style="width:100%;height:140px;object-fit:cover;display:block">
          @else
          <div style="height:140px;background:linear-gradient(135deg,#1e3a5f,#2a5298)"></div>
          @endif
          <div style="padding:14px 16px">
            <div style="font-family:Syne;font-weight:700;font-size:14px;line-height:1.4;color:#0f0f14;margin-bottom:8px">{{ Str::limit($r->title, 70) }}</div>
            <span style="font-size:12px;color:#1e3a5f;font-weight:600" x-text="$store.lang.t('Baca →', 'Read →', '阅读 →', 'اقرأ ←')">Baca →</span>
          </div>
        </a>
        @endforeach
      </div>
    </div>
    @endif
    </div>

    {{-- Slot 4: Sticky Sidebar (Desktop only) --}}
    <aside class="blog-show-sidebar" style="width:300px;flex-shrink:0;">
      <div style="position:sticky;top:20px;display:flex;flex-direction:column;gap:20px;">
        <x-adsense-block type="sidebar" />
        @include('pages.blog.partials.eximpedia-cta', ['post' => $post, 'variant' => 'sidebar'])
        <div style="background:#fff;border:1px solid #e5e2dc;border-radius:16px;padding:20px;box-shadow:0 4px 16px rgba(0,0,0,0.02)">
          <h4 style="font-family:Syne;font-weight:800;font-size:14px;color:#0b1120;margin-bottom:8px">🧮 Kalkulator Bea Masuk</h4>
          <p style="font-size:12px;color:#64748b;line-height:1.5;margin-bottom:12px">Hitung estimasi Bea Masuk, PPN 11%, dan PPh 22 impor barang secara instan &amp; akurat.</p>
          <a href="{{ route('blog.kalkulator') }}" style="display:block;text-align:center;padding:8px 14px;background:#1e3a5f;color:#fff;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none">Coba Sekarang →</a>
        </div>
        <div style="background:linear-gradient(135deg,#fffbeb 0%,#fef3c7 100%);border:1.5px solid #f5b91c;border-radius:16px;padding:20px;box-shadow:0 4px 16px rgba(245,185,28,0.08)">
          <div style="font-size:10px;font-weight:800;color:#b45309;text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px">🎬 Seri Komik 30 Episode</div>
          <h4 style="font-family:Syne;font-weight:800;font-size:14px;color:#0b1120;margin-bottom:8px">M2B Logistics Stories</h4>
          <p style="font-size:12px;color:#5c4813;line-height:1.5;margin-bottom:12px">Belajar kasus nyata kepabeanan, demurrage &amp; ekspor-impor lewat komik berseri gratis.</p>
          <a href="https://ebook.m2b.co.id/episode-01.html?utm_source=blog&amp;utm_medium=post_sidebar&amp;utm_campaign=comic_stories"
             target="_blank" rel="noopener"
             onclick="if (window.trackM2BLead) window.trackM2BLead('click_comic_ep01', 'Blog Comic Funnel', 'post_sidebar')"
             style="display:block;text-align:center;padding:8px 14px;background:#0f172a;color:#f5b91c;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;margin-bottom:6px">Mulai Episode 01 →</a>
          <a href="https://ebook.m2b.co.id/stories.html?utm_source=blog&amp;utm_medium=post_sidebar&amp;utm_campaign=comic_stories"
             target="_blank" rel="noopener"
             style="display:block;text-align:center;font-size:11.5px;color:#1e3a5f;font-weight:700;text-decoration:underline">Katalog 30 Episode</a>
        </div>
      </div>
    </aside>
  </div>
</section>
@endsection
