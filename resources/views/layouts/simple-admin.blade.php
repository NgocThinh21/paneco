<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('page_title', 'Quản trị Paneco')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-800 antialiased">
@php
    $contentActive = fn ($section) => request()->routeIs('admin.content.*') && request()->route('section') === $section;
    $adminGroups = [
        ['label' => 'Trang chủ', 'items' => [
            ['label' => 'Banner đầu trang', 'icon' => 'fa-panorama', 'url' => route('admin.banners.index'), 'active' => request()->routeIs('admin.banners.*')],
            ['label' => 'Điểm nổi bật', 'icon' => 'fa-star', 'url' => route('admin.hero-highlights.index'), 'active' => request()->routeIs('admin.hero-highlights.*')],
            ['label' => 'Thông tin công ty', 'icon' => 'fa-building', 'url' => route('admin.info.index'), 'active' => request()->routeIs('admin.info.*')],
        ]],
        ['label' => 'Nội dung chính', 'items' => [
            ['label' => 'Lĩnh vực hoạt động', 'icon' => 'fa-screwdriver-wrench', 'url' => route('admin.content.index', 'services'), 'active' => $contentActive('services')],
            ['label' => 'Dự án', 'icon' => 'fa-diagram-project', 'url' => route('admin.content.index', 'projects'), 'active' => $contentActive('projects')],
            ['label' => 'Nhân sự', 'icon' => 'fa-users', 'url' => route('admin.employees.index'), 'active' => request()->routeIs('admin.employees.*')],
            ['label' => 'Văn phòng & bản đồ', 'icon' => 'fa-location-dot', 'url' => route('admin.content.index', 'offices'), 'active' => $contentActive('offices')],
            ['label' => 'Phần mềm', 'icon' => 'fa-desktop', 'url' => route('admin.content.index', 'softwares'), 'active' => $contentActive('softwares')],
            ['label' => 'Thư viện ảnh', 'icon' => 'fa-images', 'url' => route('admin.media.index'), 'active' => request()->routeIs('admin.media.*')],
        ]],
        ['label' => 'Nội dung bổ sung', 'items' => [
            ['label' => 'Tin tức', 'icon' => 'fa-newspaper', 'url' => route('admin.content.index', 'news'), 'active' => $contentActive('news')],
            ['label' => 'Tuyển dụng', 'icon' => 'fa-user-tie', 'url' => route('admin.content.index', 'recruitments'), 'active' => $contentActive('recruitments')],
            ['label' => 'Đối tác', 'icon' => 'fa-handshake', 'url' => route('admin.content.index', 'partners'), 'active' => $contentActive('partners')],
        ]],
    ];
@endphp
<div class="min-h-screen lg:flex">
    <aside class="hidden w-72 shrink-0 flex-col bg-slate-950 text-slate-200 lg:fixed lg:inset-y-0 lg:flex">
        <a class="flex h-20 items-center gap-3 border-b border-white/10 px-6 no-underline" href="{{ route('admin.info.index') }}">
            <span class="grid h-10 w-10 place-items-center rounded-xl bg-amber-400 text-lg font-black text-slate-950">P</span>
            <span class="text-lg font-extrabold tracking-wide text-white">PANECO <span class="text-amber-400">ADMIN</span><small class="mt-0.5 block text-[11px] font-medium tracking-normal text-slate-400">Quản trị nội dung website</small></span>
        </a>
        <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-5" aria-label="Điều hướng quản trị">
            @foreach($adminGroups as $group)
                <div>
                    <p class="px-3 pb-2 text-[11px] font-bold uppercase tracking-[.16em] text-slate-500">{{ $group['label'] }}</p>
                    <div class="space-y-1">
                        @foreach($group['items'] as $item)
                            <a href="{{ $item['url'] }}" @if($item['active']) aria-current="page" @endif class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium no-underline transition {{ $item['active'] ? 'bg-amber-400 font-semibold text-slate-950 shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                                <i class="fa-solid {{ $item['icon'] }} w-5 text-center"></i><span>{{ $item['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </nav>
        <div class="border-t border-white/10 p-4">
            <a href="/" target="_blank" rel="noopener" class="mb-3 flex items-center justify-center gap-2 rounded-xl bg-amber-400 px-4 py-2.5 text-sm font-bold text-slate-950 no-underline transition hover:bg-amber-300"><i class="fa-solid fa-arrow-up-right-from-square"></i>Xem website</a>
            <div class="flex items-center justify-between gap-3 px-1">
                <div class="min-w-0"><span class="block text-[11px] text-slate-500">Đang đăng nhập</span><strong class="block truncate text-sm text-white">{{ auth()->user()->name }}</strong></div>
                <form action="{{ route('logout') }}" method="POST">@csrf<button class="rounded-lg px-3 py-2 text-xs font-semibold text-slate-300 transition hover:bg-white/10 hover:text-white" type="submit">Đăng xuất</button></form>
            </div>
        </div>
    </aside>

    <div class="min-w-0 flex-1 lg:pl-72">
        <header class="sticky top-0 z-20 border-b border-slate-200 bg-white/95 px-4 py-3 backdrop-blur sm:px-6 lg:px-8">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4">
                <div class="min-w-0"><p class="text-xs font-semibold uppercase tracking-wider text-amber-600">PANECO · QUẢN TRỊ</p><h1 class="truncate text-lg font-bold text-slate-900 sm:text-xl">@yield('page_title', 'Quản lý nội dung')</h1></div>
                <details class="relative lg:hidden">
                    <summary class="cursor-pointer list-none rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700"><i class="fa-solid fa-bars mr-2"></i>Danh mục</summary>
                    <nav class="absolute right-0 top-12 z-30 max-h-[75vh] w-72 overflow-y-auto rounded-xl border border-slate-200 bg-white p-3 shadow-xl" aria-label="Điều hướng quản trị">
                        @foreach($adminGroups as $group)
                            <p class="px-2 pb-1 pt-3 text-[10px] font-bold uppercase tracking-wider text-slate-400">{{ $group['label'] }}</p>
                            @foreach($group['items'] as $item)
                                <a href="{{ $item['url'] }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm no-underline {{ $item['active'] ? 'bg-amber-100 font-semibold text-slate-900' : 'text-slate-700 hover:bg-slate-100' }}"><i class="fa-solid {{ $item['icon'] }} w-5 text-center"></i>{{ $item['label'] }}</a>
                            @endforeach
                        @endforeach
                        <div class="mt-3 border-t border-slate-100 pt-3"><a href="/" target="_blank" rel="noopener" class="block rounded-lg px-3 py-2 text-sm font-semibold text-slate-700">Xem website</a><form action="{{ route('logout') }}" method="POST" class="px-3 py-2">@csrf<button class="text-sm font-semibold text-red-700" type="submit">Đăng xuất</button></form></div>
                    </nav>
                </details>
            </div>
        </header>
        <main class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
            @if (session('success'))<div class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800" role="status"><i class="fa-solid fa-circle-check mt-0.5"></i><span>{{ session('success') }}</span></div>@endif
            @if ($errors->any())<div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert"><p class="mb-2 font-semibold">Vui lòng kiểm tra lại thông tin:</p><ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>