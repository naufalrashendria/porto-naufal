<?php

namespace App\Console\Commands;

use App\Models\Comment;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

use function Laravel\Prompts\select;

#[Signature('comment:delete {id? : Without it, pick one of the newest 50 from a list}')]
#[Description('Delete a visitor comment from the page')]
class DeleteComment extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $comments = Comment::latest('id')->limit(50)->get();

        if ($comments->isEmpty()) {
            $this->info('Belum ada komentar.');

            return self::SUCCESS;
        }

        $comment = Comment::find($this->argument('id') ?? select(
            'Komentar mana yang dihapus?',
            $comments->mapWithKeys(fn (Comment $comment) => [$comment->id => "#{$comment->id} {$comment->name}: ".Str::limit($comment->body, 60)])->all(),
        ));

        if (! $comment) {
            $this->error('Komentar tidak ditemukan.');

            return self::FAILURE;
        }

        $comment->delete();
        $this->info("Komentar dari {$comment->name} dihapus.");

        return self::SUCCESS;
    }
}
