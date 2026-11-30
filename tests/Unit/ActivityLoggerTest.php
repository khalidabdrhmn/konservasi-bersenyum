<?php

namespace Tests\Unit;

use App\Support\ActivityLogger;
use PHPUnit\Framework\TestCase;

class ActivityLoggerTest extends TestCase
{
    public function test_sanitize_removes_secret_keys(): void
    {
        $input = [
            'name' => 'KOBE',
            'password' => 'rahasia',
            'api_token' => 'abc',
            'client_secret' => 'xyz',
            'credential_id' => '123',
            'description' => 'aman',
        ];

        $result = ActivityLogger::sanitize($input);

        $this->assertArrayHasKey('name', $result);
        $this->assertArrayHasKey('description', $result);
        $this->assertArrayNotHasKey('password', $result);
        $this->assertArrayNotHasKey('api_token', $result);
        $this->assertArrayNotHasKey('client_secret', $result);
        $this->assertArrayNotHasKey('credential_id', $result);
    }

    public function test_sanitize_keeps_safe_properties(): void
    {
        $input = ['title' => 'Program', 'status' => 'published'];

        $this->assertSame($input, ActivityLogger::sanitize($input));
    }
}