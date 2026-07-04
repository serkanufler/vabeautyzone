<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetSiteLocale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function switch(Request $request, string $locale): RedirectResponse
    {
        if (in_array($locale, SetSiteLocale::AVAILABLE, true)) {
            session(['site_locale' => $locale]);
        }

        return redirect()->back();
    }
}
