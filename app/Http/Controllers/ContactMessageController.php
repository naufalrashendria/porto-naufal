<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Mail\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class ContactMessageController extends Controller
{
    /**
     * Email the visitor's message to the site owner. Sent at once, not queued: the visitor must know if it failed.
     */
    public function store(StoreContactMessageRequest $request): RedirectResponse
    {
        try {
            Mail::to(config('app.contact_email'))->send(new ContactMessage(...$request->validated()));
        } catch (TransportExceptionInterface $exception) {
            report($exception);

            return redirect('/#contact')->withInput()->withErrors([
                'form' => 'Pesan belum terkirim karena ada gangguan. Coba lagi nanti atau kirim lewat email.',
            ]);
        }

        return redirect('/#contact')->with('contact_sent', true);
    }
}
