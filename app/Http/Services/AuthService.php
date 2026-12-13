<?php

namespace App\Http\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use App\Models\User;


class AuthService
{
    protected $userModel;

    public function __construct($userModel)
    {
        $this->userModel = $userModel;
    }
    public function login(array $credentials): ?array
    {
        $user = $this->userModel->where('email', $credentials['email'] ?? null)->first();

        if (! $user || ! Hash::check($credentials['password'] ?? '', $user->password)) {
            return null;
        }

        $tokenResult = $user->createToken(env('TOKEN_NAME', 'Personal Access Token'));

        return [
            'user' => $user,
            'token' => $tokenResult->accessToken,
            'token_type' => 'Bearer',
        ];
    }

    public function register(array $data): array
    {
        $user = $this->userModel->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        if (isset($data['role']) && Auth::check() && Auth::user()->hasRole('admin')) {
            $user->assignRole($data['role']);
        } else {
            $user->assignRole('coach');
        }

        $tokenResult = $user->createToken(env('TOKEN_NAME', 'Personal Access Token'));

        return [
            'user' => $user,
            'token' => $tokenResult->accessToken,
            'token_type' => 'Bearer',
        ];
    }
}
