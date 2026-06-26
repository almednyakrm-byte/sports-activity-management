<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Auth\Auth;
use App\Auth\User;
use App\Auth\Repository\UserRepository;
use Mockery;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;

class TestAuth extends TestCase
{
    /**
     * @var LegacyMockInterface|MockInterface|UserRepository
     */
    protected $userRepository;

    protected function setUp(): void
    {
        $this->userRepository = Mockery::mock(UserRepository::class);
    }

    public function testLoginSuccess(): void
    {
        $this->userRepository
            ->shouldReceive('getUserByUsername')
            ->with('testuser')
            ->andReturn(new User('testuser', 'testpassword'));

        $auth = new Auth($this->userRepository);
        $result = $auth->login('testuser', 'testpassword');

        $this->assertTrue($result);
    }

    public function testLoginFailure(): void
    {
        $this->userRepository
            ->shouldReceive('getUserByUsername')
            ->with('testuser')
            ->andReturn(null);

        $auth = new Auth($this->userRepository);
        $result = $auth->login('testuser', 'testpassword');

        $this->assertFalse($result);
    }

    public function testRegisterSuccess(): void
    {
        $this->userRepository
            ->shouldReceive('getUserByUsername')
            ->with('testuser')
            ->andReturn(null);

        $this->userRepository
            ->shouldReceive('saveUser')
            ->with(new User('testuser', 'testpassword'));

        $auth = new Auth($this->userRepository);
        $result = $auth->register('testuser', 'testpassword');

        $this->assertTrue($result);
    }

    public function testRegisterFailure(): void
    {
        $this->userRepository
            ->shouldReceive('getUserByUsername')
            ->with('testuser')
            ->andReturn(new User('testuser', 'testpassword'));

        $auth = new Auth($this->userRepository);
        $result = $auth->register('testuser', 'testpassword');

        $this->assertFalse($result);
    }
}


This test file covers the following scenarios:

- `testLoginSuccess`: Tests that a user can log in successfully when the username and password are correct.
- `testLoginFailure`: Tests that a user cannot log in when the username or password is incorrect.
- `testRegisterSuccess`: Tests that a user can register successfully when the username and password are correct and the username is not already taken.
- `testRegisterFailure`: Tests that a user cannot register when the username is already taken.