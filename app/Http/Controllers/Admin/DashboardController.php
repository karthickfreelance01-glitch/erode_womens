<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\SeoSetting;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total'     => Enquiry::count(),
            'new'       => Enquiry::where('status', 'new')->count(),
            'today'     => Enquiry::whereDate('created_at', today())->count(),
            'month'     => Enquiry::whereBetween('created_at', [now()->startOfMonth(), now()])->count(),
            'admitted'  => Enquiry::where('status', 'admitted')->count(),
            'unread'    => Enquiry::unread()->count(),
            'seo_pages' => SeoSetting::count(),
        ];

        // Enquiries per day for the last 14 days
        $chart = [];
        for ($i = 13; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);
            $chart[] = [
                'label' => $day->format('d M'),
                'count' => Enquiry::whereDate('created_at', $day)->count(),
            ];
        }

        $byStatus = [];
        foreach (Enquiry::STATUSES as $key => $label) {
            $byStatus[$label] = Enquiry::where('status', $key)->count();
        }

        $byService = Enquiry::selectRaw("COALESCE(NULLIF(service, ''), 'General') as service, COUNT(*) as total")
            ->groupBy('service')->orderByDesc('total')->limit(6)->get();

        $recent = Enquiry::latest()->limit(8)->get();

        return view('admin.dashboard', compact('stats', 'chart', 'byStatus', 'byService', 'recent'));
    }
}
