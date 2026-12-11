<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminPreviewDataService;
use Illuminate\View\View;

class AdminSettingsController extends Controller
{
    public function __construct(
        private readonly AdminPreviewDataService $previewData,
    ) {}

    public function index(): View
    {
        return view('admin.settings', [
            'settings' => $this->previewData->systemSettingsSnapshot(),
            'auditLogs' => $this->previewData->auditLogEntries(),
        ]);
    }
}
