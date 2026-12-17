<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\CompanyInfo;
use App\Models\Employee;
use App\Models\HeroHighlight;
use App\Models\News;
use App\Models\Office;
use App\Models\Partner;
use App\Models\Project;
use App\Models\Recruitment;
use App\Models\Service;
use App\Models\Software;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function about(): View
    {
        return $this->sitePage('about');
    }

    public function services(): View
    {
        return $this->sitePage('services');
    }

    public function projects(): View
    {
        return $this->sitePage('projects');
    }

    public function contact(): View
    {
        return $this->sitePage('contact');
    }

    private function sitePage(string $page): View
    {
        $info = CompanyInfo::query()->first();
        $services = Service::query()->orderBy('sort_order')->get();
        $projects = Project::query()->where('is_visible', true)->orderByDesc('year')->orderBy('title')->get();
        $softwares = Software::query()->orderBy('sort_order')->get();
        $offices = Office::query()->orderBy('sort_order')->get();

        return view('pages.site', compact('page', 'info', 'services', 'projects', 'softwares', 'offices'));
    }

    public function index(): View
    {
        $info = CompanyInfo::first();
        $employees = Employee::query()
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->limit(8)
            ->get();

        $banners = Banner::query()->where('is_active', true)->orderBy('sort_order')->get();
        $heroHighlights = HeroHighlight::query()->where('is_active', true)->orderBy('sort_order')->get();
        $services = Service::query()->orderBy('sort_order')->get();
        $softwares = Software::query()->orderBy('sort_order')->get();
        $projects = Project::query()->where('is_visible', true)->orderByDesc('is_featured')->latest()->take(8)->get();
        $recruitments = Recruitment::query()->where('is_active', true)->where(function ($query) {
            $query->whereNull('deadline')->orWhereDate('deadline', '>=', now()->toDateString());
        })->latest()->get();
        $news = News::query()->where('is_visible', true)->whereDate('published_at', '<=', now()->toDateString())->orderByDesc('published_at')->take(3)->get();
        $partners = Partner::query()->orderBy('sort_order')->get();
        $offices = Office::query()->orderBy('sort_order')->get();
        $gallery = collect(Storage::disk('public')->files('gallery'))->sortDesc()->take(12)->values();

        return view('home-paneco', compact('info', 'employees', 'banners', 'heroHighlights', 'services', 'softwares', 'projects', 'recruitments', 'news', 'partners', 'offices', 'gallery'));
    }

    public function team(): View
    {
        $info = CompanyInfo::query()->first();
        $departments = Employee::query()
            ->where('is_visible', true)
            ->whereNotNull('department')
            ->where('department', '<>', '')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');
        $department = request()->query('department');
        $employees = Employee::query()
            ->where('is_visible', true)
            ->when($department, fn ($query) => $query->where('department', $department))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('team', compact('info', 'employees', 'departments', 'department'));
    }
}
