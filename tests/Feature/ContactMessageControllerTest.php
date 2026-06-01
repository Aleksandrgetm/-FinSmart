<?php

namespace Tests\Feature;

use App\Mail\ContactAutoReplyMail;
use App\Mail\ContactMessageMail;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactMessageControllerTest extends TestCase
{
    public function test_it_sends_a_contact_message_and_auto_reply(): void
    {
        Mail::fake();

        $response = $this->postJson('/api/contact-message', [
            'first_name' => 'Anna',
            'last_name' => 'Ozola',
            'email' => 'anna@example.com',
            'message' => 'Labdien! Vēlos saņemt vairāk informācijas.',
        ]);

        $response
            ->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Ziņa veiksmīgi nosūtīta.',
            ]);

        Mail::assertSent(ContactMessageMail::class, function (ContactMessageMail $mail): bool {
            return $mail->hasTo('info@finsmart.lv')
                && $mail->contactData['first_name'] === 'Anna'
                && $mail->contactData['last_name'] === 'Ozola'
                && $mail->contactData['email'] === 'anna@example.com'
                && $mail->contactData['message'] === 'Labdien! Vēlos saņemt vairāk informācijas.';
        });

        Mail::assertSent(ContactAutoReplyMail::class, function (ContactAutoReplyMail $mail): bool {
            return $mail->hasTo('anna@example.com')
                && $mail->contactData['first_name'] === 'Anna'
                && $mail->contactData['last_name'] === 'Ozola'
                && $mail->contactData['email'] === 'anna@example.com'
                && $mail->contactData['message'] === 'Labdien! Vēlos saņemt vairāk informācijas.';
        });
    }

    public function test_it_validates_required_fields(): void
    {
        Mail::fake();

        $response = $this->postJson('/api/contact-message', []);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors([
                'first_name',
                'last_name',
                'email',
                'message',
            ]);

        Mail::assertNothingSent();
    }
}
