<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LanguageController extends Controller
{
    public function switch(Request $request, $locale)
    {
        if (in_array($locale, ['ja', 'en'])) {
            session()->put('locale', $locale);
            session()->save(); // ← session force save කරනවා redirect කලින්
        }
        $back = $request->headers->get('referer', route('login'));
        return redirect($back);
    }
}