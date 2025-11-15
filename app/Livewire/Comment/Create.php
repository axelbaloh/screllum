<?php

namespace App\Livewire\Comment;

use Livewire\Component;
use App\Livewire\Forms\CommentForm;
use Illuminate\Support\Facades\Auth;

class Create extends Component
{
    public CommentForm $form;
    public ?int $epicId = null;
    public ?int $storyId = null;

    public function render()
    {
        return view('livewire.comment.create');
    }

    public function create()
    {
        $this->form->user_id = Auth::id();
        $this->form->epic_id = $this->epicId;
        $this->form->story_id = $this->storyId;
        $this->form->save();
        $this->dispatch('comment-created');
    }
}
