<?php

namespace App\Repositories\Eloquent;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use App\Repositories\Contracts\UserRepositoryInterface;

class EloquentUserRepository implements UserRepositoryInterface
{
    /**
     * Retrieve all users available for task assignment.
     */
    public function getAll(): Collection
    {
        // Retrieve all users ordered alphabetically.
        return User::query()
            ->orderBy('name')
            ->get();
    }
}
