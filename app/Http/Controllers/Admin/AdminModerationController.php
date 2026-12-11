<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminPreviewDataService;
use Illuminate\View\View;

class AdminModerationController extends Controller
{
    public function __construct(
        private readonly AdminPreviewDataService $previewData,
    ) {}

    public function index(): View
    {
        return view('admin.moderation', $this->previewData->moderationSnapshot());
    }
}
