@php($hero = $banners->first())
@php($heroImage = $hero?->image ? asset('storage/'.$hero->image) : asset('storage/banners/paneco-building.jpg'))
@php($companyName = $info?->name_vi ?: 'Công ty TNHH PANECO Việt Nam')
<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $info?->slogan ?: 'Triển khai bản vẽ kết cấu thép, kiểm tra kỹ thuật và hoàn thiện hồ sơ công trình.' }}">
    <title>{{ $companyName }} | Paneco Việt Nam</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root{--navy:#293e70;--navy-dark:#1f315c;--blue:#1559b7;--paper:#f5f7fa;--ink:#233248;--muted:#61718a;--line:#dfe5ed;--amber:#f3a51b}
        *{scroll-margin-top:86px}body{font-family:'Be Vietnam Pro',sans-serif;color:var(--ink);background:#fff}a{color:var(--blue)}.topline{height:7px;background:var(--navy)}
        .site-nav{background:#fff}.brand{display:flex;align-items:center;gap:10px;color:var(--navy-dark);font-size:1.35rem;font-weight:800;letter-spacing:.02em;text-decoration:none}.brand-mark{display:grid;place-items:center;width:48px;height:48px;border:2px solid var(--navy);border-radius:50%;font-size:1.45rem}.brand-logo{max-width:200px;max-height:54px;object-fit:contain}.nav-link{color:#354762;font-size:.92rem;font-weight:600}.nav-link:hover,.nav-link:focus{color:var(--blue)}
        .hero{min-height:475px;display:flex;align-items:center;background-color:#d9e5f1;background-image:linear-gradient(90deg,rgba(17,37,73,.8),rgba(24,49,91,.2)),url('{{ $heroImage }}');background-position:center;background-size:cover;color:#fff}.hero-copy{max-width:760px;padding:70px 0}.eyebrow{color:var(--amber);font-size:.77rem;font-weight:800;letter-spacing:.14em;text-transform:uppercase}.hero h1{max-width:680px;margin:12px 0;font-size:clamp(2.1rem,5vw,4rem);font-weight:800;line-height:1.14}.hero p{max-width:680px;color:#eef3fa;line-height:1.75}.btn-main{border:0;border-radius:6px;background:var(--amber);color:#182a50;font-weight:700;padding:12px 20px}.btn-main:hover{background:#ffc247;color:#182a50}.btn-ghost{border:1px solid #fff9;border-radius:6px;color:#fff;font-weight:600;padding:11px 18px}.btn-ghost:hover{background:#fff;color:var(--navy)}
        .section{padding:72px 0}.section-soft{background:var(--paper)}.section-title{color:var(--navy-dark);font-weight:800}.section-subtitle{max-width:720px;color:var(--muted);line-height:1.7}.panel,.service-card,.value-card{height:100%;border:1px solid var(--line);border-radius:12px;background:#fff;box-shadow:0 8px 24px rgba(31,49,92,.05)}.panel{padding:26px}.fact{padding:15px 16px;border:1px solid var(--line);border-radius:9px;background:#fff}.fact small{display:block;color:var(--muted)}.fact strong{color:var(--navy-dark)}.service-card{padding:24px}.service-icon{display:grid;place-items:center;width:44px;height:44px;border-radius:10px;background:#edf3fb;color:var(--blue);font-size:1.25rem}.service-card h3{margin-top:16px;color:var(--navy-dark);font-size:1.08rem;font-weight:700}.service-card p{margin-bottom:0;color:var(--muted);font-size:.94rem;line-height:1.65}
        .project-row{display:flex;align-items:center;justify-content:space-between;gap:20px;padding:17px 18px;border:1px solid var(--line);border-radius:9px;background:#fff}.project-row h3{margin:0;color:var(--navy-dark);font-size:.98rem;font-weight:700}.project-meta{color:var(--muted);font-size:.84rem;white-space:nowrap}.project-scale{color:var(--blue);font-weight:700}.software-chip{display:inline-flex;align-items:center;gap:7px;margin:4px;padding:9px 13px;border:1px solid var(--line);border-radius:30px;background:#fff;color:#344762;font-size:.88rem}.value-card{padding:20px}.value-card h3{font-size:1rem;font-weight:700;color:var(--navy-dark)}.value-card p{margin:0;color:var(--muted);font-size:.9rem;line-height:1.6}
        .people-list{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px}.person{display:flex;align-items:center;gap:12px;padding:14px;border:1px solid var(--line);border-radius:9px;background:#fff}.person-initial{display:grid;place-items:center;flex:0 0 42px;height:42px;border-radius:50%;background:#e9eff8;color:var(--navy);font-weight:800}.person-photo{width:62px;height:82px;flex:0 0 62px;border-radius:7px;object-fit:cover;object-position:center top}.person h3{margin:0;color:var(--navy-dark);font-size:.92rem;font-weight:700}.person p{margin:3px 0 0;color:var(--muted);font-size:.8rem}
        .contact-card{height:100%;border:1px solid var(--line);border-radius:12px;background:#fff;overflow:hidden}.contact-info{padding:25px}.contact-line{display:flex;gap:13px;margin:14px 0;color:var(--navy-dark)}.contact-line i{color:var(--blue)}.map-frame{width:100%;height:100%;min-height:410px;border:0;display:block}footer{padding:24px 0;background:var(--navy-dark);color:#e5ebf4}footer a{color:#fff}
        .about-section{background:#fff}.about-shell{display:grid;grid-template-columns:minmax(0,1.25fr) minmax(320px,.75fr);overflow:hidden;border:1px solid var(--line);border-radius:18px;background:#fff;box-shadow:0 18px 48px rgba(31,49,92,.09)}.about-copy{padding:clamp(28px,5vw,60px)}.about-copy .section-title{font-size:clamp(1.8rem,3vw,2.55rem);line-height:1.2}.about-lead{margin:0;color:#344762;font-size:1.08rem;font-weight:600;line-height:1.75}.about-support{margin:16px 0 0;color:var(--muted);line-height:1.8}.about-greeting{margin-top:24px;border-top:1px solid var(--line);padding-top:16px}.about-greeting summary{color:var(--blue);font-weight:700;cursor:pointer;list-style:none}.about-greeting summary::-webkit-details-marker{display:none}.about-greeting p{margin:14px 0 0;color:var(--muted);line-height:1.85;white-space:pre-line}.about-principles{position:relative;display:flex;align-items:center;overflow:hidden;background:linear-gradient(145deg,var(--navy),var(--navy-dark));color:#fff;padding:clamp(28px,4vw,48px)}.about-watermark{position:absolute;right:-15px;top:-85px;color:rgba(255,255,255,.055);font-size:23rem;font-weight:800;line-height:1}.about-principles-content{position:relative;z-index:1;width:100%}.about-side-label{color:#ffc247;font-size:.72rem;font-weight:800;letter-spacing:.14em;text-transform:uppercase}.about-principles h3{margin:9px 0 21px;font-size:1.35rem;font-weight:700}.principle-row{display:flex;gap:14px;padding:16px 0;border-top:1px solid rgba(255,255,255,.16)}.principle-number{padding-top:2px;color:#ffc247;font-size:.78rem;font-weight:800;letter-spacing:.08em}.principle-row strong{display:block;font-size:1rem}.principle-row p{margin:4px 0 0;color:#d6deed;font-size:.86rem;line-height:1.6}.site-footer{padding:54px 0 20px;background:var(--navy-dark);color:#fff}.footer-brand{display:inline-flex;align-items:center;gap:10px;color:#fff;font-size:1.3rem;font-weight:800;text-decoration:none}.footer-brand .brand-mark{border-color:#dce5f4;color:#fff}.footer-copy{max-width:350px;color:#cbd5e1;line-height:1.7}.footer-phone{display:inline-block;margin-top:6px;color:#fff;font-weight:700;text-decoration:none}.site-footer .eyebrow{color:#ffc247}.footer-facts{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px 22px;margin:0}.footer-facts div{padding:10px 0;border-bottom:1px solid rgba(255,255,255,.14)}.footer-facts dt{color:#aebbd0;font-size:.78rem;font-weight:500}.footer-facts dd{margin:4px 0 0;color:#fff;font-size:.92rem;font-weight:600}.footer-bottom{display:flex;justify-content:space-between;gap:16px;margin-top:34px;padding-top:16px;border-top:1px solid rgba(255,255,255,.16);color:#bdc8d9;font-size:.82rem}.footer-bottom a{color:#fff;text-decoration:none}        @media(max-width:991px){.hero{min-height:420px}.section{padding:58px 0}.about-shell{grid-template-columns:1fr}.about-principles{min-height:360px}.people-list{grid-template-columns:repeat(2,minmax(0,1fr))}.map-frame{min-height:330px}}
        @media(max-width:575px){.hero{min-height:410px}.hero-copy{padding:55px 0}.section{padding:48px 0}.about-copy{padding:26px 22px}.about-principles{padding:28px 22px;min-height:0}.people-list{grid-template-columns:1fr}.project-row{align-items:flex-start;flex-direction:column;gap:6px}.footer-facts{grid-template-columns:1fr}.footer-bottom{flex-direction:column}.contact-info{padding:20px}}
    </style>
</head>
<body>
<div class="topline"></div>
<nav class="navbar navbar-expand-lg site-nav sticky-top border-bottom">
    <div class="container py-2">
        <a class="brand" href="#home">
            @if($info?->logo)<img class="brand-logo" src="{{ asset('storage/'.$info->logo) }}" alt="{{ $companyName }}">@else<span class="brand-mark"><i class="bi bi-buildings"></i></span><span>PANECO</span>@endif
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main-nav" aria-label="Mở menu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="main-nav"><div class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
            <a class="nav-link" href="{{ route('about') }}">Giới thiệu</a><a class="nav-link" href="{{ route('services') }}">Lĩnh vực hoạt động</a><a class="nav-link" href="{{ route('projects') }}">Dự án</a><a class="nav-link" href="{{ route('team') }}">Nhân sự</a><a class="nav-link" href="{{ route('contact') }}">Liên hệ</a>
        </div></div>
    </div>
</nav>
<main>
    <section class="hero" id="home"><div class="container"><div class="hero-copy">
        <div class="eyebrow">{{ $hero?->badge_text ?: 'PANECO VIỆT NAM · THÀNH LẬP 2018' }}</div>
        <h1>{{ $hero?->title ?: $companyName }}</h1>
        <p>{{ $hero?->description ?: 'Triển khai bản vẽ chi tiết kết cấu thép, kiểm tra kỹ thuật và hoàn thiện hồ sơ cho các công trình dân dụng và công nghiệp tại Việt Nam và Nhật Bản.' }}</p>
        <div class="d-flex flex-wrap gap-2 mt-4"><a class="btn btn-main" href="#services">Lĩnh vực hoạt động <i class="bi bi-arrow-down-right ms-1"></i></a><a class="btn btn-ghost" href="#contact">Liên hệ Paneco</a></div>
    </div></div></section>
    <section class="section about-section" id="about">
    <div class="container">
        <div class="about-shell">
            <div class="about-copy">
                <div class="eyebrow">Về Paneco</div>
                <h2 class="section-title h2 mt-2 mb-3">{{ $companyName }}</h2>
                <p class="about-lead">{{ $info?->mission ?: 'PANECO chuyên triển khai bản vẽ chi tiết kết cấu thép, kiểm tra kỹ thuật và hoàn thiện hồ sơ cho các công trình dân dụng, công nghiệp tại Việt Nam và Nhật Bản.' }}</p>
                <p class="about-support">Chúng tôi đồng hành cùng khách hàng từ tài liệu thiết kế đến hồ sơ triển khai, chú trọng độ chính xác và chất lượng trong từng chi tiết.</p>
                <details class="about-greeting"><summary><i class="bi bi-plus-circle me-2"></i>Đọc lời chào từ Paneco</summary><p>{{ $info?->greeting ?: 'PANECO Việt Nam được thành lập ngày 07/06/2018. Chúng tôi đồng hành cùng khách hàng trong việc triển khai bản vẽ kỹ thuật, đảm bảo độ chính xác và chất lượng trong từng dự án.' }}</p></details>
            </div>
            <div class="about-principles">
                <span class="about-watermark" aria-hidden="true">P</span>
                <div class="about-principles-content"><div class="about-side-label">Cách chúng tôi làm việc</div><h3>Cam kết trong từng dự án</h3>
                    @forelse($heroHighlights as $index => $item)
                        <div class="principle-row"><span class="principle-number">0{{ $index + 1 }}</span><div><strong>{{ $item->title }}</strong><p>{{ $item->subtitle }}</p></div></div>
                    @empty
                        <div class="principle-row"><span class="principle-number">01</span><div><strong>Chính xác</strong><p>Kiểm tra kỹ lưỡng bản vẽ và thông số kỹ thuật.</p></div></div>
                        <div class="principle-row"><span class="principle-number">02</span><div><strong>Trung thực</strong><p>Minh bạch trong quy trình kỹ thuật và hợp tác.</p></div></div>
                        <div class="principle-row"><span class="principle-number">03</span><div><strong>Đúng thời hạn</strong><p>Tôn trọng tiến độ và cam kết trong từng dự án.</p></div></div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

    <section class="section section-soft" id="services"><div class="container"><div class="mb-4"><div class="eyebrow">Năng lực chuyên môn</div><h2 class="section-title h2 mt-2">Lĩnh vực hoạt động</h2><p class="section-subtitle">Các dịch vụ theo thông tin giới thiệu của PANECO Việt Nam.</p></div><div class="row g-3">
        @forelse($services as $service)<div class="col-md-6 col-lg-4"><article class="service-card"><span class="service-icon"><i class="bi {{ $service->icon ?: 'bi-rulers' }}"></i></span><h3>{{ $service->title }}</h3><p>{{ $service->description }}</p></article></div>
        @empty
            @foreach([['Tạo bản vẽ kết cấu thép','Triển khai bản vẽ chi tiết, Shop Drawing và hồ sơ kỹ thuật kết cấu thép.','bi-rulers'],['Thiết kế và thi công vật liệu xây dựng bằng thép','Hỗ trợ triển khai các hạng mục và hồ sơ kỹ thuật liên quan đến kết cấu thép.','bi-buildings'],['Dịch vụ hỗ trợ thiết kế kiến trúc','Phối hợp hồ sơ kiến trúc và kỹ thuật cho công trình.','bi-pencil-ruler']] as [$title,$description,$icon])<div class="col-md-6 col-lg-4"><article class="service-card"><span class="service-icon"><i class="bi {{ $icon }}"></i></span><h3>{{ $title }}</h3><p>{{ $description }}</p></article></div>@endforeach
        @endforelse
    </div>
    @if($softwares->isNotEmpty())<div class="mt-5"><h3 class="section-title h5 mb-2">Phần mềm đang sử dụng</h3><div>@foreach($softwares as $software)<span class="software-chip"><i class="bi bi-pc-display-horizontal"></i>{{ $software->name }} <span class="text-secondary">· {{ $software->category }}</span></span>@endforeach</div></div>
    @else<div class="mt-5"><h3 class="section-title h5 mb-2">Phần mềm đang sử dụng</h3><div>@foreach(['S/F REAL4','Autodesk Revit','Tekla Structures','Jisshihoushi','FUTURE','AutoCAD'] as $software)<span class="software-chip"><i class="bi bi-pc-display-horizontal"></i>{{ $software }}</span>@endforeach</div></div>@endif
    </div></section>

    <section class="section" id="projects"><div class="container"><div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4"><div><div class="eyebrow">Kinh nghiệm thực hiện</div><h2 class="section-title h2 mt-2 mb-1">Một số đơn hàng đã hoàn thành</h2><p class="section-subtitle mb-0">Danh sách dự án theo tài liệu giới thiệu Paneco (năm 2018).</p></div><span class="badge rounded-pill text-bg-light border px-3 py-2">Kết cấu thép · 2018</span></div><div class="row g-2">
        @forelse($projects as $project)<div class="col-md-6"><article class="project-row"><h3>{{ $project->title }}</h3><div class="project-meta">{{ $project->year }} <span class="mx-1">·</span> <span class="project-scale">{{ $project->scale_value ? number_format($project->scale_value, 0, ',', '.') . ' ' . ($project->scale_unit === 'tan' ? 'tấn' : $project->scale_unit) : 'Kết cấu thép' }}</span></div></article></div>
        @empty
            @foreach([['Dự án W',700],['Dự án điện tử',700],['PALTAR RDC',2800],['AP5 xây dựng mới',1000],['LEXUS SHIBUYA',1500],['Hội phúc lợi SANKURO',550],['Cánh tốc hành',378],['Nhà máy đốt rác Hikarigaoka',575]] as [$title,$weight])<div class="col-md-6"><article class="project-row"><h3>{{ $title }}</h3><div class="project-meta">2018 <span class="mx-1">·</span> <span class="project-scale">{{ number_format($weight, 0, ',', '.') }} tấn</span></div></article></div>@endforeach
        @endforelse
    </div></div></section>

    @if($partners->isNotEmpty())<section class="section section-soft"><div class="container"><div class="eyebrow">Đồng hành cùng Paneco</div><h2 class="section-title h2 mt-2 mb-4">Khách hàng và đối tác</h2><div class="d-flex flex-wrap align-items-center gap-3">@foreach($partners as $partner)<div class="rounded-3 border bg-white px-4 py-3">@if($partner->logo)<img src="{{ asset('storage/'.$partner->logo) }}" alt="{{ $partner->name }}" style="max-width:150px;max-height:60px;object-fit:contain" loading="lazy">@else<strong>{{ $partner->name }}</strong>@endif</div>@endforeach</div></div></section>@endif
    <section class="section section-soft" id="team"><div class="container"><div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4"><div><div class="eyebrow">Con người Paneco</div><h2 class="section-title h2 mt-2 mb-1">Đội ngũ kỹ thuật</h2><p class="section-subtitle mb-0">Kỹ sư có kinh nghiệm, am hiểu tiêu chuẩn kỹ thuật Nhật Bản và chú trọng chất lượng trong từng bản vẽ.</p><span class="small text-secondary">Danh sách nhân sự hiện là dữ liệu minh họa.</span></div><a class="btn btn-outline-primary" href="{{ route('team') }}">Thông tin nhân sự <i class="bi bi-arrow-right ms-1"></i></a></div>
        @if($employees->isNotEmpty())<div class="people-list mt-4">@foreach($employees->where('is_visible', true)->take(4) as $employee)@php($initials = collect(preg_split('/\s+/', trim($employee->full_name)))->filter()->take(2)->map(fn ($word) => mb_substr($word, 0, 1))->implode(''))<article class="person">@if($employee->photo)<img class="person-photo" src="{{ asset('storage/'.$employee->photo) }}" alt="Ảnh minh họa {{ $employee->full_name }}" loading="lazy">@else<span class="person-initial">{{ mb_strtoupper($initials) }}</span>@endif<div><h3>{{ $employee->full_name }}</h3><p>{{ $employee->position }}</p></div></article>@endforeach</div>
        @else<div class="panel mt-4"><p class="mb-0 text-secondary">PANECO quy tụ đội ngũ kỹ sư và chuyên gia triển khai bản vẽ kết cấu thép, kiểm tra kỹ thuật và hoàn thiện hồ sơ dự án. Danh sách cá nhân sẽ được cập nhật khi có thông tin được công ty xác nhận.</p></div>@endif
    </div></section>

    @if($news->isNotEmpty() || $recruitments->isNotEmpty())<section class="section"><div class="container"><div class="row g-4">@if($recruitments->isNotEmpty())<div class="col-lg-6"><div class="eyebrow">Cơ hội nghề nghiệp</div><h2 class="section-title h3 mt-2">Tuyển dụng</h2>@foreach($recruitments as $job)<article class="project-row mb-2"><h3>{{ $job->title }}</h3><span class="project-meta">{{ $job->location }}</span></article>@endforeach</div>@endif @if($news->isNotEmpty())<div class="col-lg-6"><div class="eyebrow">Cập nhật</div><h2 class="section-title h3 mt-2">Tin tức</h2>@foreach($news as $article)<article class="project-row mb-2"><div><h3>{{ $article->title }}</h3><span class="project-meta">{{ $article->published_at?->format('d/m/Y') }}</span></div></article>@endforeach</div>@endif</div></div></section>@endif
    @if($gallery->isNotEmpty())<section class="section section-soft"><div class="container"><div class="eyebrow">Hình ảnh</div><h2 class="section-title h2 mt-2 mb-4">Thư viện công trình</h2><div class="row g-3">@foreach($gallery as $image)<div class="col-6 col-md-4 col-lg-3"><img class="w-100 rounded-3" style="height:190px;object-fit:cover" src="{{ asset('storage/'.$image) }}" alt="Hình ảnh hoạt động Paneco" loading="lazy"></div>@endforeach</div></div></section>@endif

    <section class="section" id="contact"><div class="container"><div class="mb-4"><div class="eyebrow">Kết nối với Paneco</div><h2 class="section-title h2 mt-2">Thông tin liên hệ</h2></div><div class="row g-4 align-items-stretch">
        <div class="col-lg-5"><div class="contact-card contact-info"><h3 class="section-title h5 mb-3">{{ $companyName }}</h3><p class="text-secondary">{{ $info?->name_en ?: 'Paneco Viet Nam Company Limited' }}</p>
            <div class="contact-line"><i class="bi bi-telephone-fill"></i><div><small class="d-block text-secondary">Điện thoại / Zalo</small><a class="fw-bold text-decoration-none" href="tel:{{ preg_replace('/[^0-9+]/', '', $info?->phone ?: '+84-936 270 853') }}">{{ $info?->phone ?: '+84-936 270 853' }}</a>@if($info?->phone_2)<span class="mx-2 text-secondary">·</span><a class="fw-bold text-decoration-none" href="tel:{{ preg_replace('/\D+/', '', $info->phone_2) }}">{{ $info->phone_2 }}</a>@else <span class="mx-2 text-secondary">·</span><a class="fw-bold text-decoration-none" href="tel:0359122161">0359 122 161</a>@endif</div></div>
            @if($info?->zalo_link)<a class="btn btn-outline-primary btn-sm rounded-pill mb-3" href="{{ $info->zalo_link }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-chat-dots-fill me-1"></i>Nhắn Zalo</a>@endif
            <hr><h4 class="section-title h6 mb-3">Văn phòng</h4>
            @if($offices->isNotEmpty())@foreach($offices as $office)<div class="contact-line"><i class="bi bi-geo-alt-fill"></i><div><strong class="d-block">{{ $office->name }}</strong><span class="small text-secondary">{{ $office->address }}</span><br><a class="small text-decoration-none" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($office->address) }}" target="_blank" rel="noopener noreferrer">Xem bản đồ</a></div></div>@endforeach
            @else<div class="contact-line"><i class="bi bi-geo-alt-fill"></i><div><strong class="d-block">Trụ sở TP. Hồ Chí Minh</strong><span class="small text-secondary">231-233 Lê Thánh Tôn, Phường Bến Thành, Quận 1, TP. Hồ Chí Minh</span></div></div><div class="contact-line"><i class="bi bi-geo-alt-fill"></i><div><strong class="d-block">Chi nhánh Phan Rang</strong><span class="small text-secondary">16 Nguyễn Thị Minh Khai, Phường Đô Vinh, TP. Phan Rang - Tháp Chàm, Tỉnh Ninh Thuận</span></div></div>@endif
        </div></div>
        <div class="col-lg-7"><div class="contact-card h-100"><div class="d-flex flex-wrap align-items-center justify-content-between gap-2 border-bottom p-3"><div><h3 class="section-title h6 mb-1">Bản đồ trụ sở</h3><span class="small text-secondary">{{ $offices->first()?->address ?: '231-233 Lê Thánh Tôn, Quận 1, TP. Hồ Chí Minh' }}</span></div><a class="btn btn-sm btn-outline-primary" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($offices->first()?->address ?: '231-233 Lê Thánh Tôn, Phường Bến Thành, Quận 1, TP. Hồ Chí Minh') }}" target="_blank" rel="noopener noreferrer">Chỉ đường <i class="bi bi-arrow-up-right ms-1"></i></a></div><iframe class="map-frame" title="Bản đồ văn phòng Paneco" src="https://maps.google.com/maps?q={{ urlencode($offices->first()?->address ?: '231-233 Lê Thánh Tôn, Phường Bến Thành, Quận 1, TP. Hồ Chí Minh') }}&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div></div>
    </div></div></section>
</main>
<footer class="site-footer" id="company-overview">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <a class="footer-brand" href="#home"><span class="brand-mark"><i class="bi bi-buildings"></i></span><span>PANECO</span></a>
                <h2 class="h5 fw-bold mt-4 mb-2">{{ $companyName }}</h2>
                <p class="footer-copy">{{ $info?->slogan ?: 'Triển khai bản vẽ kỹ thuật kết cấu thép tại Việt Nam và Nhật Bản.' }}</p>
                <a class="footer-phone" href="tel:{{ preg_replace('/[^0-9+]/', '', $info?->phone ?: '+84-936 270 853') }}"><i class="bi bi-telephone-fill me-2"></i>{{ $info?->phone ?: '+84-936 270 853' }}</a>
            </div>
            <div class="col-lg-8">
                <div class="eyebrow">Tổng quan doanh nghiệp</div>
                <h2 class="h4 fw-bold mt-2 mb-4">Thông tin công ty</h2>
                <dl class="footer-facts">
                    <div><dt>Tên tiếng Anh</dt><dd>{{ $info?->name_en ?: 'Paneco Viet Nam Company Limited' }}</dd></div>
                    <div><dt>Ngày thành lập</dt><dd>{{ $info?->founded_date?->format('d/m/Y') ?: '07/06/2018' }}</dd></div>
                    <div><dt>Mã số doanh nghiệp</dt><dd>{{ $info?->tax_code ?: '4201796727' }}</dd></div>
                    <div><dt>Vốn điều lệ</dt><dd>{{ $info?->charter_capital ?: '1.000.000.000 VND' }}</dd></div>
                    <div><dt>Người đại diện</dt><dd>{{ $info?->legal_representative ?: 'Trương Đức Kiệt' }}</dd></div>
                </dl>
            </div>
        </div>
        <div class="footer-bottom"><span>© {{ now()->year }} {{ $companyName }}</span><a href="#home">Về đầu trang ↑</a></div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
