<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AccessCodeController extends Controller
{
    public function showForm()
    {
        return view('access-code');
    }

    public function verify(Request $request)
{
    $request->validate([
        'code' => 'required|string',
    ]);

    $validCodes = collect(config('access.codes'));

    if ($validCodes->contains($request->code)) {

        session()->regenerate();
        session(['site_access_granted' => true]);

        return redirect('/');
    }

    return back()->withErrors([
        'code' => 'Invalid authorization code.',
    ]);
}

}
