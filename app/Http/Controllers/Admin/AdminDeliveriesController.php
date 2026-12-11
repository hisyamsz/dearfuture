<?php

namespace App\Http\Controllers\Admin;

use App\Enums\LetterStatus;
use App\Http\Controllers\Controller;
use App\Services\AdminPreviewDataService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDeliveriesController extends Controller
{
    public function __construct(
        private readonly AdminPreviewDataService $previewData,
    ) {}

    public function index(Request $request): View
    {
        $allowedFilters = array_keys(LetterStatus::adminFilterLabels());
        $requestedFilter = (string) $request->query('status', 'all');
        $statusFilter = in_array($requestedFilter, $allowedFilters, true) ? $requestedFilter : 'all';

        return view('admin.deliveries', [
            'rows' => $this->previewData->deliveriesByStatus($statusFilter),
            'statusFilter' => $statusFilter,
            'filterLabels' => LetterStatus::adminFilterLabels(),
        ]);
    }
}
