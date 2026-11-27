<?php

namespace Tests\Feature;

use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    private array $valid = [
        'name' => 'Budi', 'email' => 'budi@example.com',
        'message' => 'Halo, saya ingin berkolaborasi.',
    ];

    public function test_valid_submission_sends_mail(): void
    {
        Mail::fake();
        $this->post(route('contact.store'), $this->valid)
            ->assertRedirect(route('home').'#contact')
            ->assertSessionHas('sent');
        Mail::assertSent(ContactMessage::class, fn ($m) => $m->hasReplyTo('budi@example.com'));
    }

    public function test_honeypot_blocks_mail_but_looks_successful(): void
    {
        Mail::fake();
        $this->post(route('contact.store'), $this->valid + ['website' => 'spam.com'])
            ->assertSessionHas('sent');
        Mail::assertNothingSent();
    }

    public function test_invalid_input_returns_errors_to_contact_section(): void
    {
        Mail::fake();
        $this->post(route('contact.store'), ['name' => '', 'email' => 'x', 'message' => 'pendek'])
            ->assertRedirect(route('home').'#contact')
            ->assertSessionHasErrors(['name', 'email', 'message']);
        Mail::assertNothingSent();
    }
}