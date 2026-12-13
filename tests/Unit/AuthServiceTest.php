<?php

namespace Tests\Unit;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Http\Services\AuthService;
use App\Models\User;
use Tests\TestCase;
use Mockery;


class AuthServiceTest extends TestCase
{
    /**
     * A basic unit test example.
     */

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
    public function test_register()
    {

        Hash::shouldReceive('make')->once()->andReturn('fake-hashed-password');
        Auth::shouldReceive('check')->once()->andReturn(false);

        $userMock = Mockery::mock(User::class);
        $userMock->shouldReceive('createToken')->once()->andReturn((object) ['accessToken' => 'fake-token']);

        $userMock->shouldReceive('assignRole')->once()->with('coach');

        $userModelMock = Mockery::mock();
        $userModelMock->shouldReceive('create')
            ->once()
            ->with([
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => 'fake-hashed-password',
            ])
            ->andReturn($userMock);

        $service = new AuthService($userModelMock);

        $result = $service->register([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'role' => 'coach',
        ]);


        $this->assertArrayHasKey('user', $result);
        $this->assertArrayHasKey('token', $result);
        $this->assertArrayHasKey('token_type', $result);
        $this->assertEquals('fake-token', $result['token']);
        $this->assertEquals('Bearer', $result['token_type']);
    }

    public function test_login_with_wrong_credentials(): void
    {
        $queryMock = Mockery::mock();
        $queryMock->shouldReceive('first')->once()->andReturn(null);

        $userModelMock = Mockery::mock();
        $userModelMock->shouldReceive('where')
            ->once()
            ->with('email', 'wrong@example.com')
            ->andReturn($queryMock);

        $service = new AuthService($userModelMock);

        $result = $service->login([
            'email' => 'wrong@example.com',
            'password' => 'wrongpass',
        ]);

        $this->assertNull($result);
    }


    public function test_register_with_admin_role()
    {
        // Simulamos el hash
        Hash::shouldReceive('make')
            ->once()
            ->andReturn('fake-hashed-password');

        // Simulamos que hay un usuario autenticado
        Auth::shouldReceive('check')
            ->once()
            ->andReturn(true);

        // Simulamos al administrador autenticado
        $adminMock = Mockery::mock();

        $adminMock->shouldReceive('hasRole')
            ->once()
            ->with('admin')
            ->andReturn(true);

        Auth::shouldReceive('user')
            ->once()
            ->andReturn($adminMock);

        // Mock del usuario que estamos registrando
        $userMock = Mockery::mock(User::class);

        $userMock->shouldReceive('assignRole')
            ->once()
            ->with('admin');

        $userMock->shouldReceive('createToken')
            ->once()
            ->andReturn((object) ['accessToken' => 'fake-token']);

        // Mock del modelo
        $userModelMock = Mockery::mock();

        $userModelMock->shouldReceive('create')
            ->once()
            ->with([
                'name' => 'Test User',
                'email' => 'test@example.com',
                'password' => 'fake-hashed-password',
            ])
            ->andReturn($userMock);

        // Instanciamos el servicio
        $service = new AuthService($userModelMock);

        // Ejecutamos el registro solicitando rol admin
        $result = $service->register([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        // Verificamos la respuesta
        $this->assertArrayHasKey('user', $result);
        $this->assertArrayHasKey('token', $result);
        $this->assertArrayHasKey('token_type', $result);

        $this->assertEquals('fake-token', $result['token']);
        $this->assertEquals('Bearer', $result['token_type']);
    }


    public function test_register_with_non_admin_user()
    {
        Hash::shouldReceive('make')
            ->once()
            ->andReturn('fake-hashed-password');

        Auth::shouldReceive('check')
            ->once()
            ->andReturn(true);

        $authenticatedUserMock = Mockery::mock();

        $authenticatedUserMock->shouldReceive('hasRole')
            ->once()
            ->with('admin')
            ->andReturn(false);

        Auth::shouldReceive('user')
            ->once()
            ->andReturn($authenticatedUserMock);

        $userMock = Mockery::mock(User::class);

        $userMock->shouldReceive('assignRole')
            ->once()
            ->with('coach');

        $userMock->shouldReceive('createToken')
            ->once()
            ->andReturn((object) ['accessToken' => 'fake-token']);

        $userModelMock = Mockery::mock();

        $userModelMock->shouldReceive('create')
            ->once()
            ->andReturn($userMock);

        $service = new AuthService($userModelMock);

        $result = $service->register([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $this->assertEquals('fake-token', $result['token']);
        $this->assertEquals('Bearer', $result['token_type']);
    }


    public function test_login_successful(): void
    {
        Hash::shouldReceive('check')
            ->once()
            ->with('password123', 'hashed-password')
            ->andReturn(true);

        $userMock = new class {
            public $password = 'hashed-password';

            public function createToken($name)
            {
                return (object) [
                    'accessToken' => 'fake-token',
                ];
            }
        };

        $queryMock = Mockery::mock();

        $queryMock->shouldReceive('first')
            ->once()
            ->andReturn($userMock);

        $userModelMock = Mockery::mock();

        $userModelMock->shouldReceive('where')
            ->once()
            ->with('email', 'test@example.com')
            ->andReturn($queryMock);

        $service = new AuthService($userModelMock);

        $result = $service->login([
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $this->assertNotNull($result);
        $this->assertSame($userMock, $result['user']);
        $this->assertEquals('fake-token', $result['token']);
        $this->assertEquals('Bearer', $result['token_type']);
    }
}
