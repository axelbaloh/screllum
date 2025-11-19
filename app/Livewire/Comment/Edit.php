<?php

namespace App\Livewire\Comment;

use Livewire\Component;
use App\Livewire\Forms\CommentForm;
use App\Models\Comment;
use Illuminate\Support\Facades\Gate;

class Edit extends Component
{
    public CommentForm $form;
    public int $commentId;
    private bool $initialized = false;

    public function render()
    {
        if (!$this->initialized) {
            $this->form->setComment($this->commentId);
            $this->initialized = true;
        }
        return view('livewire.comment.edit');
    }

    public function edit()
    {
        $comment = Comment::findOrFail($this->commentId);
        Gate::authorize('update', $comment);

        $this->form->save();
        $this->dispatch('comment-updated');
    }
}
