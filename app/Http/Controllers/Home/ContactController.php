<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'min:2',
                'max:100',
            ],

            'email' => [
                'required',
                'email:rfc',
                'max:150',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'service' => [
                'required',
                'string',
                Rule::in([
                    'Laravel Application Development',
                    'FastAPI Backend Development',
                    'MERN Stack Development',
                    'Flutter App Development',
                    'Software Architecture',
                    'API Development and Integration',
                    'Dashboard and Web Portal',
                    'Maintenance and Optimization',
                    'Other',
                ]),
            ],

            'subject' => [
                'required',
                'string',
                'min:3',
                'max:200',
            ],

            'message' => [
                'required',
                'string',
                'min:10',
                'max:5000',
            ],
        ], [
            'name.required' => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'service.required' => 'Please select the required service.',
            'service.in' => 'Please select a valid service.',
            'subject.required' => 'Please enter the project subject.',
            'message.required' => 'Please describe your project requirements.',
            'message.min' => 'The project details must contain at least 10 characters.',
        ]);

        Contact::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'service' => $validated['service'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => Contact::STATUS_PENDING,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with(
            'success',
            'Your project inquiry has been submitted successfully. I will contact you as soon as possible.'
        );
    }
}
