<?php

namespace App\Http\Controllers;

use App\Actions\Users\CreateUserAction;
use App\DTOs\UserData;
use App\Enums\UserRole;
use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::query()->with('manager:id,name')->orderBy('id')->paginate(10);

        return view('users.index', ['users' => $users]);
    }

    public function create(): View
    {
        return view('users.create', [
            'roles' => [UserRole::Manager, UserRole::TL, UserRole::Developer],
            'managers' => User::where('role', UserRole::Manager)->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(StoreUserRequest $request, CreateUserAction $action): RedirectResponse
    {
        $action->execute(UserData::fromRequest($request));

        return redirect()->route('users.index')->with('success', 'User created.');
    }
}
