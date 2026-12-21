@extends('layouts.public-page')

@section('title', 'Nhân sự')

@section('content')
<main id="top">
    <section class="page-hero"><div class="container"><div class="eyebrow">Con người PANECO</div><h1 class="mt-2 mb-3">Đội ngũ kỹ thuật</h1><p>Kỹ sư và chuyên viên phối hợp triển khai bản vẽ kết cấu thép, kiểm tra kỹ thuật và hoàn thiện hồ sơ dự án.</p></div></section>
    <section class="page-main"><div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4"><div><h2 class="h3 fw-bold mb-1" style="color:var(--dark)">Nhân sự</h2><p class="text-secondary mb-0">{{ $employees->count() }} hồ sơ mẫu</p></div><a class="btn btn-primary" style="background:var(--navy);border-color:var(--navy)" href="{{ route('contact') }}">Liên hệ PANECO</a></div>
        <div class="alert alert-warning border-0 small">Đây là dữ liệu minh họa để hoàn thiện giao diện. Vui lòng thay bằng danh sách nhân sự đã được công ty xác nhận trước khi sử dụng chính thức.</div>
        @if($employees->isNotEmpty())<div class="row g-3">@foreach($employees as $employee)<div class="col-md-6 col-lg-4"><article class="person-card h-100">@if($employee->photo)<img class="avatar" src="{{ asset('storage/'.$employee->photo) }}" alt="Ảnh minh họa {{ $employee->full_name }}" loading="lazy">@else<span class="avatar d-grid place-items-center">{{ mb_strtoupper(mb_substr($employee->full_name, 0, 1)) }}</span>@endif<div><h2 class="h6 fw-bold mb-1">{{ $employee->full_name }}</h2><p class="small text-secondary mb-1">{{ $employee->position }}</p>@if($employee->department)<span class="badge text-bg-light">{{ $employee->department }}</span>@endif</div></article></div>@endforeach</div>@else<div class="page-card text-muted">Chưa có hồ sơ nhân sự được bật hiển thị.</div>@endif
    </div></section>
</main>
@endsection
