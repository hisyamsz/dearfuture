<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminLoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    public function showLogin(): View
    {
        return view('admin.login');
    }

    public function authenticate(AdminLoginRequest $request): RedirectResponse
    {
        $request->validated();

        return redirect()->route('admin.dashboard');
    }
}
