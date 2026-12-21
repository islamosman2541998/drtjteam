<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function switch(Request $request, string $locale)
    {
        $request->session()->put('admin_locale', $locale);

        // Go back to the page the switch was clicked on (never to another switch link).
        $back = (string) $request->headers->get('referer');
        $isSwitch = str_contains($back, '/'.trim(config('admin.path'), '/').'/lang/');
        $sameSite = $back !== '' && str_starts_with($back, url('/'));

        return redirect()->to($sameSite && ! $isSwitch ? $back : route($request->user() ? 'admin.dashboard' : 'admin.login'));
    }
}
