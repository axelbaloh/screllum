<?php

namespace App\Livewire\Comment;

use Livewire\Component;
use App\Models\Comment;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Auth;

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

        $comments = $query->orderBy('created_at', 'desc')->get();

        return view('livewire.comment.listing', [
            'comments' => $comments
        ]);
    }

    public function createComment()
    {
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
        // Vérifier que l'utilisateur est le propriétaire
        if ($comment && $comment->user_id === Auth::id()) {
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
        // Vérifier que l'utilisateur est le propriétaire
        if ($comment && $comment->user_id === Auth::id()) {
            $comment->delete();
        }
        $this->openDropdownCommentId = null;
    }
}
