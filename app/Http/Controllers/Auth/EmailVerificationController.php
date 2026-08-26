<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

class EmailVerificationController extends Controller
{
    // Toon de "verifieer je e-mail" pagina
    public function notice()
    {
        return view('auth.verify-email');
    }

    // Verwerk de verificatielink die per mail verstuurd werd
    public function verify(EmailVerificationRequest $request)
    {
        $request->fulfill();

        return redirect()->route('user.dashboard');
    }

    // Stuur een nieuwe verificatiemail
    public function send(Request $request)
    {
        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'Verification link sent!');
    }
}
