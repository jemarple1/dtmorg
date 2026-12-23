<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Mail\ContactMessageMail;
use App\Services\SettingStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('pages.contact');
    }

    public function store(StoreContactRequest $request, SettingStore $settings): RedirectResponse
    {
        $to = $settings->get('contact_email', config('mail.from.address'));

        Mail::to($to)->queue(new ContactMessageMail($request->safe()->only(['name', 'email', 'message'])));

        return back()->with('status', 'Thank you. Your message has been received.');
    }
}
