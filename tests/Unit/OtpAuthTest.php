<?php

namespace Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Illuminate\Support\Facades\Cache;
use App\Services\M360;

class OtpAuthTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    public function test_otp_is_sent_successfully(): void
    {
        $this->mock(M360::class)
            ->shouldReceive('sendOTP')
            ->once()
            ->with('09123456789', 'auth')
            ->andReturn(true);
        $response = $this->postJson('/api/auth/otp/send', [
            'phone_number' => '09123456789',
        ]);
        $response->assertOk()->assertJson(['type' => 'OTP_Sent']);
    }

    public function test_otp_send_fails_with_invalid_phone_format(): void
    {
        $response = $this->postJson('/api/auth/otp/send', [
            'phone_number' => '+63912345678',
        ]);
        $response->assertUnprocessable();
    }

    public function test_otp_send_returns_500_when_sms_service_fails(): void
    {
        $this->mock(M360::class)
            ->shouldReceive('sendOTP')
            ->once()
            ->andThrow(new \Exception('M360 down'));
        $response = $this->postJson('/api/auth/otp/send', [
            'phone_number' => '09123456789',
        ]);
        $response->assertStatus(500)->assertJson(['type' => 'System_Error']);
    }
}
