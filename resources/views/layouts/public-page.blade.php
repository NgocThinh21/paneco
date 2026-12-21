<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $info?->slogan ?: 'PANECO Việt Nam — triển khai bản vẽ kết cấu thép và hỗ trợ kỹ thuật xây dựng.' }}">
    <title>@yield('title') | {{ $info?->name_vi ?: 'PANECO Việt Nam' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root{--navy:#293e70;--dark:#1f315c;--blue:#1559b7;--paper:#f5f7fa;--ink:#233248;--muted:#61718a;--line:#dfe5ed;--amber:#f3a51b}
        body{font-family:'Be Vietnam Pro',sans-serif;color:var(--ink);background:var(--paper)}.topline{height:7px;background:var(--navy)}.site-nav{background:#fff}.brand{display:flex;align-items:center;gap:10px;color:var(--dark);font-size:1.3rem;font-weight:800;text-decoration:none}.brand-mark{display:grid;place-items:center;width:44px;height:44px;border:2px solid var(--navy);border-radius:50%;font-size:1.3rem}.nav-link{color:#354762;font-size:.92rem;font-weight:600}.nav-link:hover,.nav-link:focus{color:var(--blue)}
        .page-hero{padding:58px 0;background:linear-gradient(110deg,rgba(23,43,82,.94),rgba(41,62,112,.83)),url('{{ asset('storage/banners/paneco-building.jpg') }}') center 46%/cover;color:#fff}.page-hero .eyebrow{color:#ffc247;font-size:.76rem;font-weight:800;letter-spacing:.15em;text-transform:uppercase}.page-hero h1{font-size:clamp(2rem,4vw,3.1rem);font-weight:800}.page-hero p{max-width:760px;margin:0;color:#e2e9f4;line-height:1.8}.page-main{min-height:55vh;padding:48px 0 72px}.page-card{height:100%;padding:25px;border:1px solid var(--line);border-radius:14px;background:#fff;box-shadow:0 8px 24px rgba(31,49,92,.05)}.page-card h2,.page-card h3{color:var(--dark);font-weight:700}.text-muted-custom{color:var(--muted);line-height:1.8}.service-icon{display:grid;place-items:center;width:46px;height:46px;border-radius:12px;background:#edf3fb;color:var(--blue);font-size:1.25rem}.project-card{overflow:hidden;border:1px solid var(--line);border-radius:13px;background:#fff}.project-art{display:grid;place-items:center;height:150px;background:linear-gradient(145deg,#e8eef7,#d8e4f2);color:#385585;font-size:2.5rem}.project-card-body{padding:18px}.person-card{display:flex;align-items:center;gap:14px;padding:17px;border:1px solid var(--line);border-radius:12px;background:#fff}.avatar{display:block;flex:0 0 84px;width:84px;height:112px;object-fit:cover;object-position:center top;border-radius:8px;background:#e9eff8;color:var(--navy);font-size:1.1rem;font-weight:800}.map-frame{width:100%;min-height:400px;border:0}.site-footer{padding:45px 0 18px;background:var(--dark);color:#fff}.site-footer a{color:#fff}.footer-title{color:#ffc247;font-size:.76rem;font-weight:800;letter-spacing:.13em;text-transform:uppercase}.footer-list{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px 20px;margin:0}.footer-list dt{color:#aebbd0;font-size:.76rem;font-weight:500}.footer-list dd{margin:2px 0;color:#fff;font-size:.88rem;font-weight:600}.footer-bottom{display:flex;justify-content:space-between;gap:14px;margin-top:24px;padding-top:14px;border-top:1px solid #ffffff26;color:#cbd5e1;font-size:.8rem}.footer-bottom a{text-decoration:none}
        @media(max-width:575px){.page-hero{padding:44px 0}.page-main{padding:34px 0 50px}.page-card{padding:20px}.map-frame{min-height:320px}.footer-list{grid-template-columns:1fr}.footer-bottom{flex-direction:column}}
    </style>
</head>
<body><div class="topline"></div>
<nav class="navbar navbar-expand-lg site-nav sticky-top border-bottom"><div class="container py-2">
    <a class="brand" href="{{ url('/') }}"><span class="brand-mark"><i class="bi bi-buildings"></i></span><span>PANECO</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#site-nav" aria-label="Mở menu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="site-nav"><div class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <a class="nav-link" href="{{ route('about') }}">Giới thiệu</a><a class="nav-link" href="{{ route('services') }}">Lĩnh vực hoạt động</a><a class="nav-link" href="{{ route('projects') }}">Dự án</a><a class="nav-link" href="{{ route('team') }}">Nhân sự</a><a class="nav-link" href="{{ route('contact') }}">Liên hệ</a>
    </div></div>
</div></nav>
@yield('content')
<footer class="site-footer"><div class="container"><div class="row g-4">
    <div class="col-lg-4"><a class="brand text-white" href="{{ url('/') }}"><span class="brand-mark border-light text-white"><i class="bi bi-buildings"></i></span>PANECO</a><h2 class="h6 fw-bold mt-3">{{ $info?->name_vi ?: 'Công ty TNHH PANECO Việt Nam' }}</h2><p class="small text-white-50">{{ $info?->slogan ?: 'Triển khai bản vẽ kết cấu thép tại Việt Nam và Nhật Bản.' }}</p><a class="fw-semibold text-decoration-none" href="tel:{{ preg_replace('/[^0-9+]/', '', $info?->phone ?: '+84-936 270 853') }}"><i class="bi bi-telephone me-2"></i>{{ $info?->phone ?: '+84-936 270 853' }}</a></div>
    <div class="col-lg-8"><div class="footer-title mb-3">Tổng quan doanh nghiệp</div><dl class="footer-list">
        <div><dt>Tên tiếng Anh</dt><dd>{{ $info?->name_en ?: 'Paneco Viet Nam Company Limited' }}</dd></div><div><dt>Ngày thành lập</dt><dd>{{ $info?->founded_date?->format('d/m/Y') ?: '07/06/2018' }}</dd></div><div><dt>Mã số doanh nghiệp</dt><dd>{{ $info?->tax_code ?: '4201796727' }}</dd></div><div><dt>Vốn điều lệ</dt><dd>{{ $info?->charter_capital ?: '1.000.000.000 VND' }}</dd></div><div><dt>Người đại diện</dt><dd>{{ $info?->legal_representative ?: 'Trương Đức Kiệt' }}</dd></div>
    </dl></div>
</div><div class="footer-bottom"><span>© {{ now()->year }} {{ $info?->name_vi ?: 'PANECO Việt Nam' }}</span><a href="#top" onclick="window.scrollTo({top:0,behavior:'smooth'});return false">Về đầu trang ↑</a></div></div></footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body>
</html>
