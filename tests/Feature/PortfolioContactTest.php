<?php

namespace Tests\Feature;

use App\Mail\ContactFormMail;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PortfolioContactTest extends TestCase
{
    public function test_contact_returns_a_confirmation_for_the_json_form(): void
    {
        Mail::fake();

        $this->withSession(['locale' => 'en'])->postJson('/contact-send', [
            'fullName' => 'Portfolio Test',
            'email' => 'visitor@example.com',
            'comments' => 'Testing the new portfolio form.',
        ])->assertOk()->assertJsonPath('success', true)->assertJsonStructure(['message']);

        Mail::assertSent(ContactFormMail::class, 1);
    }

    public function test_contact_returns_field_errors_without_sending_mail(): void
    {
        Mail::fake();

        $this->postJson('/contact-send', [
            'fullName' => 'Portfolio Test',
            'email' => 'invalid',
            'comments' => '',
        ])->assertOk()
            ->assertJsonPath('success', false)
            ->assertJsonValidationErrors(['email', 'comments']);

        Mail::assertNothingSent();
    }

    public function test_contact_remains_usable_as_a_standard_html_form(): void
    {
        Mail::fake();

        $this->from('/')->post('/contact-send', [
            'fullName' => 'Portfolio Test',
            'email' => 'invalid',
        ], ['Accept' => 'text/html'])
            ->assertRedirect('/')
            ->assertSessionHasErrors(['email', 'comments']);

        $this->from('/')->post('/contact-send', [
            'fullName' => 'Portfolio Test',
            'email' => 'visitor@example.com',
            'comments' => 'Testing the HTML form.',
        ], ['Accept' => 'text/html'])
            ->assertRedirect('/')
            ->assertSessionHas('success');

        Mail::assertSent(ContactFormMail::class, 1);
    }
}
