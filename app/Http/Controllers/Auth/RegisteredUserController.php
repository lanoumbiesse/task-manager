<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Services\UserService;
use App\Http\Requests\Auth\RegisterUserRequest;


class RegisteredUserController extends Controller
{
     /**
     * Inject the user service.
     */
    public function __construct(
        protected UserService $userService
    ) {}
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(RegisterUserRequest $request): RedirectResponse
    {
            // Retrieve only validated registration data.
        $data = $request->validated();

        // Create the user through the service layer.
        $user = $this->userService->register($data);

        // Dispatch the registration event.
        event(new Registered($user));

        // Log in the newly registered user.
        Auth::login($user);

        // Redirect the user to the dashboard.
        return redirect(route('dashboard', [], false));
    }
}
