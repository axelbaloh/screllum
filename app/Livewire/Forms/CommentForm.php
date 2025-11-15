<?php

namespace App\Livewire\Forms;

use Livewire\Attributes\Validate;
use Livewire\Form;
use App\Models\Comment;

class CommentForm extends Form
{
    #[Validate('required|string|min:1')]
    public $content;

    #[Validate('nullable|integer|exists:epics,epic_id')]
    public $epic_id;

    #[Validate('nullable|integer|exists:userstories,story_id')]
    public $story_id;

    #[Validate('required|integer|exists:users,id')]
    public $user_id;

    #[Validate('nullable|integer|exists:comments,comment_id')]
    public $comment_id;

    public function setComment($comment_id)
    {
        $comment = Comment::findOrFail($comment_id);
        $this->comment_id = $comment_id;
        $this->fill($comment);
    }

    public function save()
    {
        $this->validate();
        $comment = $this->comment_id ? Comment::find($this->comment_id) : new Comment;
        $comment->fill($this->pull());
        $comment->save();

        // Store the comment_id for use after save
        $this->comment_id = $comment->comment_id;
    }

    public function messages()
    {
        return [
            'content.required' => 'Le contenu du commentaire est obligatoire.',
            'content.min' => 'Le commentaire doit contenir au moins un caractère.',
        ];
    }
}
