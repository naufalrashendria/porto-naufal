<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Comment;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class CommentControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    private const array COMMENT = ['comment_name' => 'Budi', 'comment' => 'Keren sekali'];

    public function test_comment_with_photo_is_saved_and_shown_on_the_page(): void
    {
        $response = $this->followingRedirects()->post('/comments', [...self::COMMENT, 'photo' => UploadedFile::fake()->image('foto.png', 96, 96)]);

        $response->assertOk()->assertSee('Komentar terkirim')->assertSeeInOrder(['(1)', 'Budi', 'Keren sekali'])->assertSee('src="data:image/png;base64,', false);
        $this->assertDatabaseHas('comments', ['name' => 'Budi', 'body' => 'Keren sekali']);
    }

    public function test_comment_without_photo_is_saved(): void
    {
        $response = $this->post('/comments', self::COMMENT);

        $response->assertRedirect('/#comment-form')->assertSessionHasNoErrors();
        $this->assertDatabaseHas('comments', ['name' => 'Budi', 'photo' => null]);
    }

    public function test_html_in_a_comment_is_escaped(): void
    {
        Comment::factory()->create(['name' => '<b>Budi</b>', 'body' => '<script>alert(1)</script>']);

        $response = $this->get('/');

        $response->assertSee('<b>Budi</b>')->assertSee('<script>alert(1)</script>');
        $response->assertDontSee('<b>Budi</b>', false)->assertDontSee('<script>alert(1)</script>', false);
    }

    #[TestWith(['comment_name', '', 'Nama belum diisi.'])]
    #[TestWith(['comment', '', 'Komentar belum diisi.'])]
    public function test_empty_field_is_rejected(string $field, string $value, string $error): void
    {
        $response = $this->followingRedirects()->post('/comments', [...self::COMMENT, $field => $value]);

        $response->assertOk()->assertSee($error);
        $this->assertDatabaseEmpty('comments');
    }

    #[TestWith(['comment_name', 61, 60])]
    #[TestWith(['comment', 501, 500])]
    public function test_too_long_field_is_rejected(string $field, int $length, int $max): void
    {
        $response = $this->post('/comments', [...self::COMMENT, $field => str_repeat('a', $length)]);

        $response->assertRedirect('/#comment-form')->assertSessionHasErrors([$field => "Terlalu panjang, maksimal {$max} karakter."]);
        $this->assertDatabaseEmpty('comments');
    }

    #[TestWith(['besar.png'])]
    #[TestWith(['berat.png'])]
    #[TestWith(['gambar.svg'])]
    #[TestWith(['palsu.png'])]
    public function test_unusable_photo_is_rejected(string $name): void
    {
        $photo = match ($name) {
            'besar.png' => UploadedFile::fake()->image($name, 257, 257),
            'berat.png' => UploadedFile::fake()->image($name, 96, 96)->size(41),
            'gambar.svg' => UploadedFile::fake()->createWithContent($name, '<svg xmlns="http://www.w3.org/2000/svg" onload="alert(1)"/>'),
            'palsu.png' => UploadedFile::fake()->createWithContent($name, '<?php echo 1;'),
        };

        $response = $this->post('/comments', [...self::COMMENT, 'photo' => $photo]);

        $response->assertSessionHasErrors(['photo' => 'Foto tidak bisa dipakai. Coba foto JPG, PNG, atau WebP lain.']);
        $this->assertDatabaseEmpty('comments');
    }

    public function test_fourth_comment_within_a_minute_is_refused(): void
    {
        foreach (range(1, 3) as $attempt) {
            $this->post('/comments', self::COMMENT);
        }

        $response = $this->post('/comments', self::COMMENT);

        $response->assertRedirect('/#comment-form')->assertSessionHasErrors('comment_form');
        $this->assertDatabaseCount('comments', 3);
    }
}
