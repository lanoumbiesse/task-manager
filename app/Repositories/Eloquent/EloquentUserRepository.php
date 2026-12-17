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

       /**
     * Create a new user in the database.
     */
    public function create(array $data): User
    {
        // Persist the user data and return the created user.
        return User::create($data);
    }
}
