<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(ContactRequest $request): RedirectResponse
    {
        $back = route('home').'#contact';
        $success = 'Terima kasih, pesan Anda sudah terkirim. Saya akan membalas secepatnya.';

        // Honeypot terisi => bot. Pura-pura sukses, jangan kirim email.
        if ($request->filled('website')) {
            return redirect()->to($back)->with('sent', $success);
        }

        try {
            Mail::to(config('portfolio.email'))
                ->send(new ContactMessage($request->safe()->only(['name', 'email', 'message'])));
        } catch (\Throwable $e) {
            report($e);

            return redirect()->to($back)->withInput()->withErrors([
                'send' => 'Pesan belum terkirim. Silakan kirim langsung ke email saya.',
            ]);
        }

        return redirect()->to($back)->with('sent', $success);
    }
}