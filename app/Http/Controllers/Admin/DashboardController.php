<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Submission;
use App\Models\Certificate;
use App\Models\Event;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_submissions' => Submission::count(),
            'pending' => Submission::baru()->count(),
            'in_review' => Submission::pengecekanBerkas()->count(),
            'needs_revision' => Submission::perluRevisi()->count(),
            'in_process' => Submission::proses()->count(),
            'completed' => Submission::selesai()->count(),
            'total_certificates' => Certificate::count(),
            'published_certificates' => Certificate::published()->count(),
            'total_events' => Event::count(),
        ];

        $recentSubmissions = Submission::with(['event', 'reviewer'])
            ->latest()
            ->take(10)
            ->get();

        $monthlyStats = $this->getMonthlyStats();

        return view('admin.dashboard', compact('stats', 'recentSubmissions', 'monthlyStats'));
    }

    private function getMonthlyStats()
    {
        return Certificate::published()
            ->selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, COUNT(*) as count')
            ->selectRaw('SUM(skp_poin_peserta) as total_skp')
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();
    }
}
