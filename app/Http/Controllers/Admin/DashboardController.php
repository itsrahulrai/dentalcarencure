<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Inquiry;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;

class DashboardController extends Controller
{
    public function index()
    {
        $pagesTotal = Page::count();
        $pagesPublished = Page::where('is_published', true)->count();
        $blogsTotal = Blog::count();
        $blogsPublished = Blog::where('is_published', true)->count();
        $inquiriesTotal = Inquiry::count();
        $inquiriesUnread = Inquiry::where('is_read', false)->count();
        $appointmentsCount = Inquiry::where('type', 'appointment')->count();
        $contactCount = Inquiry::where('type', '!=', 'appointment')->count();
        $inquiriesToday = Inquiry::whereDate('created_at', Carbon::today())->count();

        $stats = [
            'pages_total' => $pagesTotal,
            'pages_published' => $pagesPublished,
            'pages_draft' => max(0, $pagesTotal - $pagesPublished),
            'blogs_total' => $blogsTotal,
            'blogs_published' => $blogsPublished,
            'blogs_draft' => max(0, $blogsTotal - $blogsPublished),
            'inquiries_total' => $inquiriesTotal,
            'inquiries_unread' => $inquiriesUnread,
            'inquiries_today' => $inquiriesToday,
            'appointments_count' => $appointmentsCount,
            'contact_count' => $contactCount,
            'settings_count' => Setting::count(),
        ];

        // Last 7 days inquiry & appointment trend
        $chartLabels = [];
        $chartAppointments = [];
        $chartContacts = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartLabels[] = $date->format('D, M j');
            $chartAppointments[] = Inquiry::whereDate('created_at', $date)
                ->where('type', 'appointment')
                ->count();
            $chartContacts[] = Inquiry::whereDate('created_at', $date)
                ->where('type', '!=', 'appointment')
                ->count();
        }

        $inquiryChart = [
            'labels' => $chartLabels,
            'appointments' => $chartAppointments,
            'contacts' => $chartContacts,
            'week_total' => array_sum($chartAppointments) + array_sum($chartContacts),
        ];

        $recentInquiries = Inquiry::latest()->take(6)->get();
        $recentBlogs = Blog::orderByDesc('published_at')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'inquiryChart', 'recentInquiries', 'recentBlogs'));
    }

    public function clearCache()
    {
        Artisan::call('optimize:clear');

        return back()->with('success', 'All application, route, config & view caches cleared successfully.');
    }
}
