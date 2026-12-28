<?php

namespace Tests\Feature\Console\Commands;

use App\Models\Comment;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class DeleteCommentTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_deletes_only_the_given_comment(): void
    {
        [$spam, $kept] = Comment::factory()->count(2)->create();

        $this->artisan('comment:delete', ['id' => $spam->id])->assertSuccessful();

        $this->assertModelMissing($spam);
        $this->assertModelExists($kept);
    }

    public function test_fails_when_the_comment_does_not_exist(): void
    {
        $comment = Comment::factory()->create();

        $this->artisan('comment:delete', ['id' => $comment->id + 1])->assertFailed();

        $this->assertModelExists($comment);
    }
}
