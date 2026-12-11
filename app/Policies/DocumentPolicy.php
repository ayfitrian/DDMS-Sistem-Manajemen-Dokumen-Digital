<?php

namespace App\Policies;

use App\Enums\DocumentStatus;
use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function view(User $user, Document $document): bool
    {
        if (! $user->is_active) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        return $document->owner_id === $user->id || (bool) $document->is_shared;
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }

    public function update(User $user, Document $document): bool
    {
        if (! $user->is_active) {
            return false;
        }

        if ($user->isAdmin()) {
            return $document->status !== DocumentStatus::Archived;
        }

        return $document->owner_id === $user->id && $document->status === DocumentStatus::Draft;
    }

    public function uploadVersion(User $user, Document $document): bool
    {
        return $this->update($user, $document);
    }

    public function delete(User $user, Document $document): bool
    {
        if (! $user->is_active) {
            return false;
        }

        if ($document->status !== DocumentStatus::Draft) {
            return false;
        }

        return $user->isAdmin() || $document->owner_id === $user->id;
    }

    public function download(User $user, Document $document): bool
    {
        return $this->view($user, $document);
    }

    public function changeStatus(User $user, Document $document, DocumentStatus $targetStatus): bool
    {
        if (! $user->is_active) {
            return false;
        }

        return $document->status->canTransitionTo(
            $targetStatus,
            $user->role,
            $document->owner_id === $user->id
        );
    }

    public function archive(User $user, Document $document): bool
    {
        return $user->is_active && $user->isAdmin() && $document->status === DocumentStatus::Approved;
    }

    public function restore(User $user, Document $document): bool
    {
        return $user->is_active && $user->isAdmin() && $document->status === DocumentStatus::Archived;
    }
}
