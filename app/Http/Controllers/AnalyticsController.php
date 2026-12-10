<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsService;

/**
 * Halaman Dashboard Analitik + grafik (admin dan operator).
 */
class AnalyticsController extends Controller
{
    public function index(AnalyticsService $analytics)
    {
        return view('analytics.index', [
            'analytics' => $analytics->data(),
        ]);
    }
}
