<?php

namespace App\Http\Controllers;

use App\Enums\PaperTheme;
use App\Services\PreviewLetterStore;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OpenLetterController extends Controller
{
    public function __construct(
        private readonly PreviewLetterStore $previewStore,
    ) {}

    public function show(Request $request, string $code): View
    {
        $viewData = $this->previewStore->resolveOpenViewData(
            code: $code,
            themeQuery: $request->query('theme'),
            roleQuery: (string) $request->query('role', 'self'),
        );

        return view('open', [
            ...$viewData,
            'themes' => PaperTheme::options(),
        ]);
    }
}
