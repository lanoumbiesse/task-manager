<?php

namespace App\Repositories\Contracts;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface UserRepositoryInterface
{
    /**
     * Retrieve all users available for task assignment.
     */
    public function getAll(): Collection;

        /**
     * Create a new user in the database.
     *
     * @param array $data Validated user data.
     */
    public function create(array $data): User;
}
