<?php

namespace App\Livewire\Comment;

use Livewire\Component;
use App\Models\Comment;
use App\Models\Epic;
use App\Models\Userstory;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class Listing extends Component
{
    public ?int $epicId = null;
    public ?int $storyId = null;
    public $showCommentForm = null;
    public $editingCommentId = null;
    public $openDropdownCommentId = null;

    public function render()
    {
        $query = Comment::with('user');

        if ($this->epicId) {
            $query->where('epic_id', $this->epicId);
        }
        if ($this->storyId) {
            $query->where('story_id', $this->storyId);
        }

        $comments = $query->orderBy('updated_at', 'desc')->get();

        // Déterminer le projet pour vérifier les permissions
        $project = null;
        if ($this->epicId) {
            $epic = Epic::with('project')->find($this->epicId);
            $project = optional($epic)->project;
        } elseif ($this->storyId) {
            $story = Userstory::with('epic.project')->find($this->storyId);
            $project = optional(optional($story)->epic)->project;
        }

        $canCreateComment = $project ? Gate::allows('create', [Comment::class, $project]) : false;

        return view('livewire.comment.listing', [
            'comments' => $comments,
            'canCreateComment' => $canCreateComment
        ]);
    }

    public function createComment()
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
            Gate::authorize('create', [Comment::class, $project]);
        }

        $this->showCommentForm = 'create';
    }

    #[On('comment-created')]
    public function closeCommentForm()
    {
        $this->showCommentForm = null;
    }

    public function toggleDropdown(int $commentId)
    {
        $this->openDropdownCommentId = $this->openDropdownCommentId === $commentId ? null : $commentId;
    }

    public function editComment(int $commentId)
    {
        $comment = Comment::find($commentId);
        if ($comment) {
            Gate::authorize('update', $comment);
            $this->editingCommentId = $commentId;
            $this->showCommentForm = 'edit';
            $this->openDropdownCommentId = null;
        }
    }

    #[On('comment-updated')]
    public function closeCommentEditForm()
    {
        $this->showCommentForm = null;
        $this->editingCommentId = null;
    }

    public function deleteComment(int $commentId)
    {
        $comment = Comment::find($commentId);
        if ($comment) {
            Gate::authorize('delete', $comment);
            $comment->delete();
        }
        $this->openDropdownCommentId = null;
    }
}
