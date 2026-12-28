<?php

namespace Tests\Feature\Http\Controllers;

use App\Mail\ContactMessage;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Mail;
use PHPUnit\Framework\Attributes\TestWith;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class ContactMessageControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    private const array MESSAGE = ['name' => "Budi O'Neil", 'email' => 'budi@example.com', 'message' => "Halo <b>Naufal</b> & tim,\nada proyek?"];

    public function test_valid_message_is_emailed_to_the_owner_and_confirmed(): void
    {
        Mail::fake();

        $response = $this->post('/contact', self::MESSAGE);

        $response->assertRedirect('/#contact')->assertSessionHasNoErrors();
        $this->get('/')->assertOk()->assertSee('Pesan terkirim');
        Mail::assertSent(ContactMessage::class, fn (ContactMessage $mail) => $mail->hasTo('naufalrashendria@gmail.com')
            && $mail->hasReplyTo('budi@example.com')
            && $mail->hasSubject("Pesan portofolio dari Budi O'Neil"));
    }

    public function test_email_shows_the_message_exactly_as_typed(): void
    {
        $mail = new ContactMessage(...self::MESSAGE);

        $mail->assertSeeInOrderInText(["Budi O'Neil <budi@example.com>", "Halo <b>Naufal</b> & tim,\nada proyek?"]);
    }

    #[TestWith(['name', '', 'Nama belum diisi.'])]
    #[TestWith(['email', '', 'Email belum diisi.'])]
    #[TestWith(['email', 'bukan-email', 'Alamat email tidak valid.'])]
    #[TestWith(['message', '', 'Pesan belum diisi.'])]
    public function test_invalid_field_is_rejected_and_the_input_is_kept(string $field, string $value, string $error): void
    {
        Mail::fake();

        $response = $this->followingRedirects()->post('/contact', [...self::MESSAGE, $field => $value]);

        $response->assertOk()->assertSee($error)->assertSee($field === 'message' ? "Budi O'Neil" : 'Halo <b>Naufal</b>');
        Mail::assertNothingSent();
    }

    #[TestWith(['name', 101, 100])]
    #[TestWith(['message', 5001, 5000])]
    public function test_too_long_field_is_rejected(string $field, int $length, int $max): void
    {
        Mail::fake();

        $response = $this->post('/contact', [...self::MESSAGE, $field => str_repeat('a', $length)]);

        $response->assertRedirect('/#contact')->assertSessionHasErrors([$field => "Terlalu panjang, maksimal {$max} karakter."]);
        Mail::assertNothingSent();
    }

    public function test_failed_delivery_is_reported_and_keeps_the_input(): void
    {
        Exceptions::fake();
        Mail::shouldReceive('to->send')->once()->andThrow(new TransportException('SMTP down'));

        $response = $this->post('/contact', self::MESSAGE);

        $response->assertRedirect('/#contact')->assertSessionHasErrors('form')->assertSessionHasInput('message', self::MESSAGE['message']);
        $response->assertSessionMissing('contact_sent');
        Exceptions::assertReported(TransportException::class);
    }

    public function test_sixth_message_within_a_minute_is_refused(): void
    {
        Mail::fake();
        foreach (range(1, 5) as $attempt) {
            $this->post('/contact', self::MESSAGE);
        }

        $response = $this->post('/contact', self::MESSAGE);

        $response->assertRedirect('/#contact')->assertSessionHasErrors(['form' => 'Terlalu banyak pesan. Coba lagi sebentar lagi.']);
        Mail::assertSentTimes(ContactMessage::class, 5);
    }
}
