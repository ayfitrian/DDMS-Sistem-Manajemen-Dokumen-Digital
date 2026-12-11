<?php

namespace App\Policies;

use App\Models\DocumentCategory;
use App\Models\User;

class DocumentCategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    public function manage(User $user): bool
    {
        return $user->is_active && $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $this->manage($user);
    }

    public function update(User $user, DocumentCategory $category): bool
    {
        return $this->manage($user);
    }

    public function toggle(User $user, DocumentCategory $category): bool
    {
        return $this->manage($user);
    }
}
