<?php

namespace App\Http\Controllers;

use App\Http\Requests\SwitchLocaleRequest;
use Illuminate\Http\RedirectResponse;

class LocaleController extends Controller
{
    public function switch(SwitchLocaleRequest $request): RedirectResponse
    {
        session(['locale' => $request->validated('locale')]);

        return back();
    }
}
