<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminPreviewDataService;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __construct(
        private readonly AdminPreviewDataService $previewData,
    ) {}

    public function index(): View
    {
        return view('admin.dashboard', [
            'metrics' => $this->previewData->overviewMetrics(),
            'queue' => $this->previewData->queueHealth(),
            'dailySeries' => $this->previewData->weeklyVolumeSeries(),
        ]);
    }
}
