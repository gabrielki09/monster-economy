<?php

namespace App\Services\Auth;

use App\Http\Resources\UserResource;
use App\Models\User;
use App\Repositories\Interface\UserInterface;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Hash;

class AuthUserService
{
    public function __construct(
        protected UserInterface $userRepository
    ){}

    private function generateToken(User $user): string
    {
        return $user->createToken('api')->plainTextToken;
    }

    private function findByEmail(string $email): ?User
    {
        return $this->userRepository->findBy(
            parameters: [
                'email' => $email
            ],
            columns: [
                'id',
                'name',
                'password',
                'email'
            ]
        ) ?? throw new AuthenticationException('E-mail ou senha incorretos.');
    }

    private function authenticationPayload(User $user): array
    {
        return [
            'user' => new UserResource($user),
            'token_type' => 'Bearer',
            'token' => $this->generateToken($user)
        ];
    }

    public function login(string $email, string $password)
    {
        /** @var \App\Models\User $user */
        $user = $this->findByEmail($email);

        if (! Hash::check($password, $user->password) ) throw new AuthenticationException('E-mail ou senha incorretos.');

        return $this->authenticationPayload($user);
    }

    public function register(array $data)
    {
        return $this->authenticationPayload(user: $this->userRepository->create($data));
    }
}
