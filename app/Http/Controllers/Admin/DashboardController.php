<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Category;
use App\Models\Comment;
use App\Models\News;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $stats = [
            ['label' => __('admin.stats.new_appointments'), 'value' => Appointment::where('status', 'new')->count(), 'icon' => 'bi-bell', 'color' => 'danger', 'url' => route('admin.appointments.index', ['status' => 'new'])],
            ['label' => __('admin.stats.today_appointments'), 'value' => Appointment::where('created_at', '>=', $today)->count(), 'icon' => 'bi-calendar-day', 'color' => 'success', 'url' => route('admin.appointments.index', ['created_at_from' => $today->toDateString()])],
            ['label' => __('admin.stats.month_appointments'), 'value' => Appointment::where('created_at', '>=', $today->copy()->startOfMonth())->count(), 'icon' => 'bi-calendar3', 'color' => 'primary', 'url' => route('admin.appointments.index', ['created_at_from' => $today->copy()->startOfMonth()->toDateString()])],
            ['label' => __('admin.stats.pending_comments'), 'value' => Comment::where('is_approved', false)->count(), 'icon' => 'bi-chat-dots', 'color' => 'warning', 'url' => route('admin.comments.index', ['is_approved' => 0])],
            ['label' => __('admin.nav.posts'), 'value' => Post::count(), 'icon' => 'bi-journal-text', 'color' => 'info', 'url' => route('admin.posts.index')],
            ['label' => __('admin.nav.pages'), 'value' => Page::count(), 'icon' => 'bi-file-earmark-richtext', 'color' => 'secondary', 'url' => route('admin.pages.index')],
            ['label' => __('admin.nav.news'), 'value' => News::count(), 'icon' => 'bi-newspaper', 'color' => 'dark', 'url' => route('admin.news.index')],
            ['label' => __('admin.nav.categories'), 'value' => Category::count(), 'icon' => 'bi-folder2-open', 'color' => 'teal', 'url' => route('admin.categories.index')],
        ];

        // Appointments per day for the last 30 days
        $from = $today->copy()->subDays(29);
        $perDay = Appointment::where('created_at', '>=', $from)
            ->selectRaw('DATE(created_at) as d, COUNT(*) as c')->groupBy('d')->pluck('c', 'd');
        $chart = ['labels' => [], 'values' => []];
        for ($day = $from->copy(); $day <= $today; $day->addDay()) {
            $chart['labels'][] = $day->format('m/d');
            $chart['values'][] = (int) ($perDay[$day->toDateString()] ?? 0);
        }

        $byStatus = Appointment::query()->select('status', DB::raw('COUNT(*) as c'))->groupBy('status')->pluck('c', 'status');
        $statusChart = collect(Appointment::STATUSES)->map(fn ($s) => [
            'label' => __("admin.statuses.$s"), 'value' => (int) ($byStatus[$s] ?? 0), 'color' => (new Appointment(['status' => $s]))->statusColor(),
        ])->values();

        $sources = Appointment::query()
            ->selectRaw("CASE WHEN COALESCE(utm_source, '') <> '' THEN utm_source WHEN COALESCE(source_url, '') <> '' OR ip IS NOT NULL THEN ? ELSE ? END as s, COUNT(*) as c",
                [__('admin.source_website'), __('admin.source_dashboard')])
            ->groupBy('s')->orderByDesc('c')->limit(6)->pluck('c', 's');

        return view('admin.dashboard', [
            'stats' => $stats,
            'chart' => $chart,
            'statusChart' => $statusChart,
            'sources' => $sources,
            'latestAppointments' => Appointment::with('service')->latest()->take(8)->get(),
            'pendingComments' => Comment::with('post')->where('is_approved', false)->latest()->take(5)->get(),
            'topPosts' => Post::query()->orderByDesc('views')->take(5)->get(),
            'health' => $this->health(),
        ]);
    }

    /** Quick checks of what makes the site visible and measurable. */
    protected function health(): array
    {
        $tracking = collect(['ga4' => 'Google Analytics', 'gtm' => 'Tag Manager', 'gads' => 'Google Ads', 'meta_pixel' => 'Meta', 'snap_pixel' => 'Snapchat',
            'tiktok_pixel' => 'TikTok', 'x_pixel' => 'X', 'linkedin' => 'LinkedIn', 'clarity' => 'Clarity'])
            ->filter(fn ($label, $key) => setting($key.'_enabled') && setting($key === 'gads' ? 'gads_id' : ($key === 'linkedin' ? 'linkedin_id' : $key.'_id')))
            ->values();

        return [
            ['ok' => (bool) setting('seo_indexing', true), 'label' => __('admin.health.indexing'), 'url' => route('admin.settings', 'seo')],
            ['ok' => (bool) setting('verify_google'), 'label' => __('admin.health.search_console'), 'url' => route('admin.settings', 'seo')],
            ['ok' => tracking_active() && $tracking->isNotEmpty(), 'label' => __('admin.health.tracking').($tracking->isNotEmpty() ? ' ('.$tracking->implode('، ').')' : '').(setting('tracking_enabled', true) && ! tracking_active() ? ' — '.__('admin.health.tracking_dev') : ''), 'url' => route('admin.settings', 'tracking')],
            ['ok' => (bool) setting('page_cache_enabled', true), 'label' => __('admin.health.page_cache'), 'url' => route('admin.settings', 'performance')],
            ['ok' => ! config('app.debug'), 'label' => __('admin.health.debug'), 'url' => null],
            ['ok' => str_starts_with(config('app.url'), 'https://'), 'label' => __('admin.health.https'), 'url' => null],
        ];
    }
}
