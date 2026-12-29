<?php

namespace App\Http\Controllers;

use App\Http\Requests\AppointmentRequest;
use App\Support\Appointments;
use App\Support\Clinic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function show(Request $request): View
    {
        return view('pages.book-appointment', [
            'places' => Appointments::places(),
            'dates' => Appointments::dates(),
            'treatments' => Appointments::treatments(),
            'chosen' => Clinic::treatments()->firstWhere('slug', $request->query('treatment'))['name'] ?? null,
        ]);
    }

    /** Validate the request, then hand it to WhatsApp. Nothing is stored. */
    public function send(AppointmentRequest $request): RedirectResponse
    {
        return redirect()->away(Clinic::whatsappUrl($request->asMessage()));
    }
}
