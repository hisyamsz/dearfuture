<?php

namespace App\Http\Controllers;

use App\Enums\AccessLinkRole;
use App\Enums\PaperTheme;
use App\Policies\LetterAccessPolicy;
use App\Services\AccessLinkService;
use App\Services\LetterLifecycleService;
use App\Services\PreviewLetterStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class OpenLetterController extends Controller
{
    public function __construct(
        private readonly PreviewLetterStore $previewStore,
        private readonly AccessLinkService $accessLinks,
        private readonly LetterLifecycleService $lifecycle,
        private readonly LetterAccessPolicy $policy,
    ) {}

    public function show(Request $request, string $code): View
    {
        if (PreviewLetterStore::isSampleSlug($code)) {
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

        $link = $this->accessLinks->resolveValidLinkOrAbort($code, [
            AccessLinkRole::SenderOpen,
            AccessLinkRole::RecipientOpen,
        ]);

        abort_if($link->letter === null, 404);

        return view('open', $this->lifecycle->buildOpenViewData($link, $code));
    }

    public function deleted(): View
    {
        return view('open-deleted');
    }

    public function destroy(string $code): RedirectResponse
    {
        $link = $this->accessLinks->resolveValidLinkOrAbort($code, [
            AccessLinkRole::SenderOpen,
            AccessLinkRole::RecipientOpen,
        ]);

        abort_unless(
            $link->letter !== null
                && $this->policy->deleteDelivered($link)
                && $link->letter->isReadyToOpen(),
            403,
        );

        $this->lifecycle->deleteLetterWithPhotos($link->letter);

        return redirect()
            ->route('open.deleted')
            ->with('status_deleted', 'Your letter and all of its private links have been permanently deleted.');
    }

    public function photo(string $code, string $photo): Response
    {
        $link = $this->accessLinks->resolveValidLinkOrAbort($code, [
            AccessLinkRole::SenderOpen,
            AccessLinkRole::RecipientOpen,
        ]);

        $asset = $this->lifecycle->downloadUnlockedPhoto($link, $photo);

        return response($asset['bytes'], 200, [
            'Content-Type' => $asset['mime_type'],
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
