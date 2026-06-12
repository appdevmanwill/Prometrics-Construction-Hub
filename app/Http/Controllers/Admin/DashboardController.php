<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\SiteSetting;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::current();
        $inquiryTrend = collect(range(6, 0))->map(function (int $daysAgo) {
            $date = Carbon::today()->subDays($daysAgo);

            return [
                'label' => $date->format('M j'),
                'count' => Inquiry::whereDate('created_at', $date)->count(),
            ];
        });

        $maxInquiryCount = max(1, $inquiryTrend->max('count'));
        $inquiryTypes = Inquiry::query()
            ->selectRaw("CASE
                WHEN subject LIKE 'Quote Request:%' THEN 'Quotes'
                WHEN subject LIKE 'Rental/Hiring Request:%' THEN 'Rentals'
                ELSE 'General'
            END as label, COUNT(*) as total")
            ->groupBy('label')
            ->pluck('total', 'label');

        return view('admin.dashboard', compact('settings', 'inquiryTrend', 'maxInquiryCount', 'inquiryTypes'));
    }
}
