<?php

namespace App\Livewire\Comment;

use Livewire\Component;
use App\Livewire\Forms\CommentForm;
use App\Models\Epic;
use App\Models\Userstory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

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
        // Vérifier les permissions
        $project = null;
        if ($this->epicId) {
            $epic = Epic::with('project')->find($this->epicId);
            $project = optional($epic)->project;
        } elseif ($this->storyId) {
            $story = Userstory::with('epic.project')->find($this->storyId);
            $project = optional(optional($story)->epic)->project;
        }

        if ($project) {
            Gate::authorize('create', [\App\Models\Comment::class, $project]);
        }

        $this->form->user_id = Auth::id();
        $this->form->epic_id = $this->epicId;
        $this->form->story_id = $this->storyId;
        $this->form->save();
        $this->dispatch('comment-created');
    }
}
