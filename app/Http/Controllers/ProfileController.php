<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('profile');
    }

    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->validated();

        return redirect('/profile')->with('status', __('app.status.profile_updated'));
    }
}
