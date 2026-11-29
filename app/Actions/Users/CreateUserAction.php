<?php

namespace App\Actions\Users;

use App\DTOs\UserData;
use App\Models\User;

class CreateUserAction
{
    public function execute(UserData $data): User
    {
        return User::create([
            'name' => $data->name,
            'email' => $data->email,
            'password' => $data->password,
            'role' => $data->role,
            'manager_id' => $data->managerId,
        ]);
    }
}
