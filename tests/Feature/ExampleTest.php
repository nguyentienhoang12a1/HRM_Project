<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Kiểm tra tuyến đường gốc '/' chuyển hướng khách tới trang đăng nhập và trang đăng nhập phản hồi HTTP 200.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get(route('login'))->assertStatus(200);
    }
}
