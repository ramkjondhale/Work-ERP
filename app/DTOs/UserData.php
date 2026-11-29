<?php

namespace App\DTOs;

use App\Enums\UserRole;
use App\Http\Requests\StoreUserRequest;

final readonly class UserData
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
        public UserRole $role,
        public ?int $managerId
    ) {}

    public static function fromRequest(StoreUserRequest $request): self
    {
        $data = $request->validated();
        $role = UserRole::from((int) $data['role']);

        return new self(
            name: $data['name'],
            email: $data['email'],
            password: $data['password'],
            role: $role,
            managerId: $role === UserRole::Manager ? null : (int) $data['manager_id'],
        );
    }
}
