<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public const PHONE = 'regex:/^\+?[0-9][0-9 \-]{8,16}$/';

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', self::PHONE],
            'email' => ['nullable', 'email', 'max:150'],
            'message' => ['required', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Enter your name.',
            'phone.required' => 'Enter your phone number.',
            'phone.regex' => 'Enter a phone number with at least 10 digits, for example 98765 43210.',
            'email.email' => 'Enter an email address like name@example.com, or leave this blank.',
            'message.required' => 'Write a short message so we know how to help.',
        ];
    }

    /** Bring people back to the form itself, not the top of the page. */
    protected function getRedirectUrl(): string
    {
        return route('contact').'#message';
    }

    public function asMessage(): string
    {
        $data = $this->validated();

        return implode("\n", array_filter([
            'Hello Srii Clinic,',
            $data['message'],
            '',
            "Name: {$data['name']}",
            "Phone: {$data['phone']}",
            empty($data['email']) ? null : "Email: {$data['email']}",
        ], fn ($line) => $line !== null));
    }
}
