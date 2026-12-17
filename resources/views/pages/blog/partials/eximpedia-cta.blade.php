@php
    /**
     * Kotak CTA kontekstual EximPedia untuk blog m2b.co.id (utm_source=blog_m2b).
     */
    $variant = $variant ?? 'inline'; // 'inline' | 'sidebar'
    $haystack = strtolower(implode(' ', [
        (string) ($post->title ?? ''),
        (string) ($post->slug ?? ''),
        (string) ($post->category ?? ''),
        (string) ($post->focus_keyword ?? ''),
    ]));

    $cta = [
        'badge'   => 'ALAT GRATIS · EXIMPEDIA.PRO',
        'title'   => 'Cek Kode HS (BTKI 2022), Tarif Bea Masuk, FTA & Lartas INSW',
        'desc'    => 'Validasi pos tarif, preferensi FTA, dan ketentuan Lartas resmi sebelum mengajukan PIB/PEB Anda.',
        'btn'     => 'Cek Kode HS Sekarang →',
        'path'    => '/',
        'query'   => ['bagian' => 'cari'],
        'content' => 'cek_hs',
    ];

    if (preg_match('/\b(nilai\s*pabean|incoterm|incoterms|fob|cif|exw|ddp|pmk\s*81|pmk\s*144|dokumen\s*pelengkap|deklarasi\s*inisiatif)\b/i', $haystack)) {
        $cta = [
            'badge'   => 'PANDUAN RESMI · EXIMPEDIA.PRO',
            'title'   => 'Panduan Nilai Impor (CIF), Bagan Incoterms 2020 & Dokumen Wajib PIB',
            'desc'    => 'Periksa komponen penambah/pengurang nilai pabean, hindari hitung ganda freight/asuransi, dan cek daftar dokumen wajib PIB (PMK 81/2026).',
            'btn'     => 'Buka Panduan Nilai Impor →',
            'path'    => '/panduan-nilai-impor',
            'query'   => [],
            'content' => 'nilai_impor',
        ];
    } elseif (preg_match('/\b(bea\s*keluar|pungutan\s*ekspor|sawit|cpo|olein|kakao|kopi|karet|sir\s*20|eudr|hpe|harga\s*referensi|komoditas\s*ekspor)\b/i', $haystack)) {
        $cta = [
            'badge'   => 'ALAT EKSPORTIR · EXIMPEDIA.PRO',
            'title'   => 'Cek Tarif Bea Keluar, HPE Terbaru & Ketentuan EUDR Uni Eropa',
            'desc'    => 'Lihat tarif Bea Keluar & Pungutan Ekspor terverifikasi, HPE periode aktif, serta syarat negara tujuan ekspor (EUDR/GACC/FDA) per pos HS.',
            'btn'     => 'Cek Bea Keluar & Syarat Ekspor →',
            'path'    => '/bea-keluar-sawit',
            'query'   => [],
            'content' => 'bea_keluar',
        ];
    } elseif (preg_match('/\b(kalkulator|pajak\s*impor|bea\s*masuk|pdri|ppn\s*impor|pph\s*22|simulasi|demurrage|biaya\s*impor|ceisa|pib)\b/i', $haystack)) {
        $cta = [
            'badge'   => 'KALKULATOR PAJAK · EXIMPEDIA.PRO',
            'title'   => 'Simulasikan Bea Masuk, PPN & PPh Pasal 22 Impor dalam Hitungan Detik',
            'desc'    => 'Hitung estimasi total pungutan impor memakai Kurs Pajak Kemenkeu minggu berjalan, lengkap dengan asisten FOB→CIF dan lembar cetak PDF 1 halaman.',
            'btn'     => 'Buka Kalkulator Pajak Impor →',
            'path'    => '/',
            'query'   => ['bagian' => 'kalkulator'],
            'content' => 'kalkulator',
        ];
    } elseif (preg_match('/\b(packing\s*list|invoice|daftar\s*barang|manifest|banyak\s*barang)\b/i', $haystack)) {
        $cta = [
            'badge'   => 'CEK MASSAL · EXIMPEDIA.PRO',
            'title'   => 'Cek Kode HS & Lartas Banyak Barang Sekaligus dari Packing List',
            'desc'    => 'Tempel daftar barang dari invoice atau Excel untuk memeriksa kode HS, tarif, dan izin Lartas sekaligus sebelum pengajuan PIB.',
            'btn'     => 'Coba Cek Daftar Barang →',
            'path'    => '/cek-daftar',
            'query'   => [],
            'content' => 'cek_daftar',
        ];
    } elseif (preg_match('/\b(barang\s*kiriman|paket\s*luar\s*negeri|penumpang|imei|bagasi)\b/i', $haystack)) {
        $cta = [
            'badge'   => 'ALAT KIRIMAN · EXIMPEDIA.PRO',
            'title'   => 'Hitung Bea Masuk & Pajak Barang Kiriman atau Bawaan Penumpang',
            'desc'    => 'Cek ketentuan pembebasan, tarif khusus, dan estimasi pajak impor barang kiriman pos/jasa titipan sesuai aturan Bea Cukai terbaru.',
            'btn'     => 'Buka Kalkulator Barang Kiriman →',
            'path'    => '/barang-kiriman',
            'query'   => [],
            'content' => 'kiriman',
        ];
    }

    $utmParams = array_merge($cta['query'], [
        'utm_source'   => 'blog_m2b',
        'utm_medium'   => $variant === 'sidebar' ? 'cta_sidebar' : 'cta_artikel',
        'utm_campaign' => 'eximpedia_kontekstual',
        'utm_content'  => $cta['content'],
    ]);
    $targetUrl = 'https://eximpedia.pro' . $cta['path'] . '?' . http_build_query($utmParams);
@endphp

@if($variant === 'sidebar')
<div data-eximpedia-cta="sidebar" data-site-domain="m2b.co.id" style="background:linear-gradient(155deg,#0f172a 0%,#0f3d3e 100%);color:#f8fafc;border-radius:16px;padding:18px;border:1px solid rgba(20,184,166,.35);box-shadow:0 8px 24px -12px rgba(15,23,42,.35)">
    <div style="font-size:10px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#5eead4;margin-bottom:6px">{{ $cta['badge'] }}</div>
    <h4 style="font-family:Syne,sans-serif;font-size:15px;font-weight:800;line-height:1.35;color:#ffffff;margin:0 0 8px">{{ $cta['title'] }}</h4>
    <p style="font-size:12px;line-height:1.5;color:#cbd5e1;margin:0 0 12px">{{ $cta['desc'] }}</p>
    <a href="{{ $targetUrl }}" target="_blank" rel="noopener"
       onclick="if (window.trackM2BLead) window.trackM2BLead('click_eximpedia_cta', 'Blog EximPedia CTA', 'post_sidebar')"
       style="display:block;text-align:center;background:#0d9488;color:#ffffff;font-size:12.5px;font-weight:700;padding:10px 14px;border-radius:10px;text-decoration:none">
        {{ $cta['btn'] }}
    </a>
    <p style="font-size:11px;line-height:1.4;color:#94a3b8;margin:9px 0 0;text-align:center">Gratis 2 cek tamu · Masuk 1-klik Google untuk 5 cek/hari</p>
</div>
@else
<aside data-eximpedia-cta="inline" data-site-domain="m2b.co.id" aria-label="Alat Praktis EximPedia" style="margin:24px 0;padding:22px 26px;border-radius:14px;background:linear-gradient(135deg,#f0fdfa 0%,#ffffff 60%,#ecfeff 100%);border:1.5px solid #5eead4;box-shadow:0 8px 22px -16px rgba(13,148,136,.45)">
    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:18px">
        <div style="flex:1 1 280px;min-width:0">
            <span style="display:inline-block;font-size:11px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#0f766e;background:#ccfbf1;padding:3px 10px;border-radius:999px;margin-bottom:8px">{{ $cta['badge'] }}</span>
            <div style="font-family:Syne,sans-serif;font-size:18px;font-weight:800;line-height:1.35;color:#0f172a;margin:0 0 6px">{{ $cta['title'] }}</div>
            <p style="font-size:13.5px;line-height:1.55;color:#334155;margin:0 0 8px">{{ $cta['desc'] }}</p>
            <p style="font-size:12px;color:#475569;margin:0">Data resmi BTKI 2022, INSW, &amp; Kurs Pajak Kemenkeu · <strong>Gratis 2 cek langsung</strong> atau <strong>5 cek/hari</strong> dengan masuk 1-klik Google.</p>
        </div>
        <div style="flex:0 0 auto">
            <a href="{{ $targetUrl }}" target="_blank" rel="noopener"
               onclick="if (window.trackM2BLead) window.trackM2BLead('click_eximpedia_cta', 'Blog EximPedia CTA', 'post_inline')"
               style="display:inline-flex;align-items:center;gap:6px;background:#0f766e;color:#ffffff;font-size:13.5px;font-weight:700;padding:12px 20px;border-radius:10px;text-decoration:none;white-space:nowrap;box-shadow:0 4px 12px rgba(15,118,110,.25)">
                {{ $cta['btn'] }}
            </a>
        </div>
    </div>
</aside>
@endif
