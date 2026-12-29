<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Support\Clinic;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('pages.contact');
    }

    /** Validate the enquiry, then hand it to WhatsApp. Nothing is stored. */
    public function send(ContactRequest $request): RedirectResponse
    {
        return redirect()->away(Clinic::whatsappUrl($request->asMessage()));
    }
}
