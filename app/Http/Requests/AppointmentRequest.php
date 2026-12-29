<?php

namespace App\Http\Requests;

use App\Support\Appointments;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class AppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $dates = array_map(fn ($date) => $date->toDateString(), Appointments::dates());
        $place = $this->input('place');
        $date = $this->input('date');
        $known = is_string($place) && isset(Appointments::places()[$place]) && in_array($date, $dates, true);

        return [
            'place' => ['required', 'string', Rule::in(array_keys(Appointments::places()))],
            'treatment' => ['required', 'string', Rule::in(Appointments::treatments())],
            'date' => ['required', 'string', Rule::in($dates)],
            'time' => ['required', 'string', ...($known ? [Rule::in(Appointments::times($place, $date))] : [])],
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', ContactRequest::PHONE],
            'town' => ['required', 'string', 'max:100'],
            'email' => [Rule::requiredIf($place === Appointments::ONLINE), 'nullable', 'email', 'max:150'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'place.*' => 'Choose a clinic or an online consultation.',
            'treatment.*' => 'Choose what the visit is for.',
            'date.*' => 'Choose a day.',
            'time.required' => 'Choose a time.',
            'time.in' => 'That time is not available on this day. Choose another.',
            'name.required' => 'Enter your full name.',
            'phone.required' => 'Enter your phone number.',
            'phone.regex' => 'Enter a phone number with at least 10 digits, for example 98765 43210.',
            'town.required' => 'Enter your town or city.',
            'email.required' => 'Enter your email address. The link for an online consultation is sent there.',
            'email.email' => 'Enter an email address like name@example.com.',
            'notes.max' => 'Shorten this to 500 characters or fewer.',
        ];
    }

    /** Bring people back to the form itself, not the top of the page. */
    protected function getRedirectUrl(): string
    {
        return route('book-appointment').'#booking-form';
    }

    public function asMessage(): string
    {
        $data = $this->validated();
        $online = $data['place'] === Appointments::ONLINE;

        return implode("\n", array_filter([
            'Hello Srii Clinic, I would like to request an appointment.',
            '',
            $online ? 'Visit: Online consultation' : 'Clinic: '.Appointments::places()[$data['place']]['name'],
            "For: {$data['treatment']}",
            'Date: '.Carbon::parse($data['date'])->format('l, j F Y'),
            'Time: '.Appointments::label($data['time']),
            '',
            "Name: {$data['name']}",
            "Phone: {$data['phone']}",
            "Town: {$data['town']}",
            empty($data['email']) ? null : "Email: {$data['email']}",
            empty($data['notes']) ? null : "Notes: {$data['notes']}",
        ], fn ($line) => $line !== null));
    }
}
