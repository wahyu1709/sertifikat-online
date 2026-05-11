<?php

namespace App\Http\Controllers;

use App\Models\Submission;
use App\Models\Certificate;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'total_issued' => Certificate::published()->count(),
            'total_events' => \App\Models\Event::where('is_active', true)->count(),
            'total_submissions' => Submission::count(),
        ];

        return view('public.home', compact('stats'));
    }
}
