<?php

namespace App\Http\Controllers;

use App\Enums\PaperTheme;
use App\Services\PreviewLetterStore;
use Illuminate\View\View;

class PublicPageController extends Controller
{
    public function __construct(
        private readonly PreviewLetterStore $previewStore,
    ) {}

    public function home(): View
    {
        return view('home', [
            'themes' => PaperTheme::options(),
            'sampleLetter' => $this->previewStore->sampleOpenedLetter(),
        ]);
    }

    public function howItWorks(): View
    {
        return view('how-it-works');
    }

    public function privacy(): View
    {
        return view('privacy');
    }
}
