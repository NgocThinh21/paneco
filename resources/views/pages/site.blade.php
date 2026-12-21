@php
    $pageData = [
        'about' => ['title' => 'Giới thiệu PANECO', 'eyebrow' => 'Về chúng tôi', 'description' => 'Đối tác kỹ thuật đồng hành cùng các công trình kết cấu thép tại Việt Nam và Nhật Bản.'],
        'services' => ['title' => 'Lĩnh vực hoạt động', 'eyebrow' => 'Năng lực chuyên môn', 'description' => 'Dịch vụ kỹ thuật tập trung vào độ chính xác, phối hợp hiệu quả và tiến độ dự án.'],
        'projects' => ['title' => 'Dự án tiêu biểu', 'eyebrow' => 'Kinh nghiệm triển khai', 'description' => 'Một số đơn hàng xây dựng đã nhận trong năm 2018 theo hồ sơ giới thiệu của công ty.'],
        'contact' => ['title' => 'Liên hệ PANECO', 'eyebrow' => 'Kết nối với chúng tôi', 'description' => 'Thông tin văn phòng và bản đồ để Quý khách thuận tiện liên hệ trực tiếp.'],
    ];
    $currentPage = $pageData[$page];
@endphp
@extends('layouts.public-page')

@section('title', $currentPage['title'])

@section('content')
<main id="top">
    <section class="page-hero"><div class="container"><div class="eyebrow">{{ $currentPage['eyebrow'] }}</div><h1 class="mt-2 mb-3">{{ $currentPage['title'] }}</h1><p>{{ $currentPage['description'] }}</p></div></section>
    <section class="page-main"><div class="container">
        @if($page === 'about')
            <div class="row g-4"><div class="col-lg-8"><article class="page-card"><div class="footer-title">Câu chuyện Paneco</div><h2 class="h3 mt-2">{{ $info?->name_vi ?: 'Công ty TNHH PANECO Việt Nam' }}</h2><p class="text-muted-custom">{{ $info?->greeting ?: 'PANECO Việt Nam được thành lập ngày 07/06/2018, hoạt động trong lĩnh vực triển khai bản vẽ kết cấu thép, kiểm tra kỹ thuật và hoàn thiện hồ sơ công trình.' }}</p></article></div><div class="col-lg-4"><div class="page-card mb-4"><h3 class="h5">Sứ mệnh</h3><p class="text-muted-custom mb-0">{{ $info?->mission }}</p></div><div class="page-card"><h3 class="h5">Tầm nhìn</h3><p class="text-muted-custom mb-0">{{ $info?->vision }}</p></div></div></div>
        @elseif($page === 'services')
            <div class="row g-3">@forelse($services as $service)<div class="col-md-6 col-lg-4"><article class="page-card"><span class="service-icon"><i class="bi {{ $service->icon ?: 'bi-rulers' }}"></i></span><h2 class="h5 mt-3">{{ $service->title }}</h2><p class="text-muted-custom mb-0">{{ $service->description }}</p></article></div>@empty<div class="col-12"><div class="page-card text-muted">Thông tin dịch vụ đang được cập nhật.</div></div>@endforelse</div>
            @if($softwares->isNotEmpty())<div class="page-card mt-4"><h2 class="h5 mb-3">Phần mềm chuyên môn</h2><div class="row g-3">@foreach($softwares as $software)<div class="col-sm-6 col-lg-4"><strong>{{ $software->name }}</strong><span class="d-block small text-secondary">{{ $software->category }}@if($software->vendor) · {{ $software->vendor }}@endif</span></div>@endforeach</div></div>@endif
        @elseif($page === 'projects')
            <div class="row g-3">@forelse($projects as $project)<div class="col-sm-6 col-lg-4"><article class="project-card h-100"><div class="project-art"><i class="bi bi-buildings"></i></div><div class="project-card-body"><h2 class="h5">{{ $project->title }}</h2><div class="text-secondary small">{{ $project->year }}@if($project->scale_value) · {{ number_format($project->scale_value) }} {{ $project->scale_unit === 'tan' ? 'tấn' : $project->scale_unit }}@endif</div>@if($project->work_detail)<p class="text-muted-custom small mt-2 mb-0">{{ $project->work_detail }}</p>@endif</div></article></div>@empty<div class="col-12"><div class="page-card text-muted">Dự án sẽ được cập nhật.</div></div>@endforelse</div>
        @elseif($page === 'contact')
            <div class="row g-4"><div class="col-lg-5"><div class="page-card"><div class="footer-title">Văn phòng</div><h2 class="h4 mt-2">Thông tin liên hệ</h2><p class="mb-4"><a class="fw-bold text-decoration-none" href="tel:{{ preg_replace('/[^0-9+]/', '', $info?->phone ?: '+84-936 270 853') }}"><i class="bi bi-telephone me-2"></i>{{ $info?->phone ?: '+84-936 270 853' }}</a>@if($info?->phone_2)<br><a class="fw-bold text-decoration-none" href="tel:{{ preg_replace('/\D+/', '', $info->phone_2) }}"><i class="bi bi-telephone me-2"></i>{{ $info->phone_2 }}</a>@endif</p>
                @forelse($offices as $office)<div class="border-top py-3"><h3 class="h6 mb-1">{{ $office->name }}</h3><p class="text-muted-custom small mb-2">{{ $office->address }}</p><a class="small fw-semibold text-decoration-none" target="_blank" rel="noopener noreferrer" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($office->address) }}">Mở bản đồ <i class="bi bi-arrow-up-right"></i></a></div>@empty<p class="text-muted-custom">Vui lòng liên hệ qua số điện thoại để biết địa chỉ văn phòng.</p>@endforelse
            </div></div><div class="col-lg-7"><div class="page-card p-0 overflow-hidden"><div class="p-3 border-bottom"><h2 class="h6 mb-1">Bản đồ trụ sở</h2><span class="small text-secondary">{{ $offices->first()?->address ?: '231-233 Lê Thánh Tôn, Quận 1, TP. Hồ Chí Minh' }}</span></div><iframe class="map-frame" title="Bản đồ văn phòng PANECO" src="https://maps.google.com/maps?q={{ urlencode($offices->first()?->address ?: '231-233 Lê Thánh Tôn, Quận 1, TP. Hồ Chí Minh') }}&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div></div></div>
        @endif
    </div></section>
</main>
@endsection
