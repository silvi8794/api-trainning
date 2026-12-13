<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Mockery;
use App\Http\Services\AuthService;

class AuthControllerTest extends TestCase
{
    public function test_login_returns_token_when_credentials_are_valid()
    {
        $user = (object) [
            'id' => 1,
            'name' => 'Admin',
            'email' => 'admin@example.com',
        ];

        $mockService = Mockery::mock(AuthService::class);

        $mockService->shouldReceive('login')
            ->once()
            ->with([
                'email' => 'admin@example.com',
                'password' => 'secret',
            ])
            ->andReturn([
                'user' => $user,
                'token' => 'mocked-jwt-token',
                'token_type' => 'Bearer',
            ]);

        $controller = new AuthController($mockService);

        $request = Request::create('/api/login', 'POST', [
            'email' => 'admin@example.com',
            'password' => 'secret',
        ]);

        $response = $controller->login($request);

        $this->assertEquals(200, $response->status());

        $responseData = $response->getData(true);

        $this->assertEquals('Login successful.', $responseData['message']);
        $this->assertEquals([
            'id' => 1,
            'name' => 'Admin',
            'email' => 'admin@example.com',
        ], $responseData['user']);

        $this->assertEquals('mocked-jwt-token', $responseData['token']);
        $this->assertEquals('Bearer', $responseData['token_type']);
    }

    public function test_login_returns_unauthorized_when_credentials_are_invalid()
    {
        $mockService = Mockery::mock(AuthService::class);

        $mockService->shouldReceive('login')
            ->once()
            ->with([
                'email' => 'admin@example.com',
                'password' => 'wrongpass',
            ])
            ->andReturn(null);

        $controller = new AuthController($mockService);

        $request = Request::create('/api/login', 'POST', [
            'email' => 'admin@example.com',
            'password' => 'wrongpass',
        ]);

        $response = $controller->login($request);

        $this->assertEquals(401, $response->status());

        $this->assertEquals([
            'message' => 'Invalid credentials.',
        ], $response->getData(true));
    }
}
