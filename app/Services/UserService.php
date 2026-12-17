<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class UserService
{
    /**
     * Inject the user repository.
     */
    public function __construct(
        protected UserRepositoryInterface $userRepository
    ) {}

    /**
     * Register a new user.
     */
    public function register(array $data): User
    {
        // Hash the password before storing it.
        $data['password'] = Hash::make($data['password']);

        // Delegate user creation to the repository.
        return $this->userRepository->create($data);
    }
}
