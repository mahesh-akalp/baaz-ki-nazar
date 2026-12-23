<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\LoginLimiter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginLimitTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = 'correct-password';

    protected function setUp(): void
    {
        parent::setUp();

        // Same cache store as the live site
        config(['cache.default' => 'database']);
        $this->freezeSecond();
        User::factory()->create(['email' => 'admin@example.com', 'password' => self::PASSWORD]);
    }

    private function web(string $email, string $password = 'wrong', string $ip = '10.0.0.1', string $lang = 'en')
    {
        return $this->withServerVariables(['REMOTE_ADDR' => $ip])
            ->withSession(['app_locale' => $lang])
            ->from('/login')
            ->post('/login', ['email' => $email, 'password' => $password]);
    }

    private function api(string $email, string $password = 'wrong', string $ip = '10.0.0.1', array $extra = [])
    {
        return $this->withServerVariables(['REMOTE_ADDR' => $ip])
            ->postJson('/api/v1/auth/login', ['email' => $email, 'password' => $password] + $extra);
    }

    private function useUpAttempts(string $email = 'admin@example.com'): void
    {
        for ($i = 0; $i < LoginLimiter::MAX_PER_EMAIL; $i++) {
            $this->web($email)->assertSessionHasErrors(['email' => 'The provided login details are incorrect.']);
        }
    }

    public function test_web_login_stops_after_five_wrong_passwords_and_opens_again_after_a_minute(): void
    {
        $this->useUpAttempts();

        // Even the correct password has to wait
        $this->web('admin@example.com', self::PASSWORD)
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email' => 'Too many wrong login attempts. Please wait 60 seconds and try again.']);
        $this->assertGuest();

        $this->travel(20)->seconds();
        $this->web('admin@example.com', 'wrong', '10.0.0.1', 'hi')
            ->assertSessionHasErrors(['email' => 'लॉगिन की बहुत ज़्यादा गलत कोशिशें हुई हैं। कृपया 40 सेकंड बाद फिर से कोशिश करें।']);

        $this->travel(41)->seconds();
        $this->web('admin@example.com', self::PASSWORD)->assertRedirect(route('admin.home'));
        $this->assertAuthenticated();
    }

    public function test_slow_attempts_are_counted_too(): void
    {
        for ($i = 0; $i < LoginLimiter::MAX_PER_EMAIL; $i++) {
            $this->web('admin@example.com');
            $this->travel(30)->seconds();
        }

        $this->web('admin@example.com')
            ->assertSessionHasErrors(['email' => 'Too many wrong login attempts. Please wait 30 seconds and try again.']);
    }

    public function test_correct_login_resets_the_count(): void
    {
        for ($round = 0; $round < 3; $round++) {
            for ($i = 0; $i < LoginLimiter::MAX_PER_EMAIL - 1; $i++) {
                $this->web('admin@example.com');
            }
            $this->web('admin@example.com', self::PASSWORD)->assertRedirect(route('admin.home'));
            $this->post('/logout');
        }
    }

    public function test_web_and_api_share_the_count_and_letter_case_does_not_matter(): void
    {
        $this->web('admin@example.com');
        $this->web('ADMIN@example.com');
        $this->api('admin@example.com')->assertStatus(401);
        $this->api('Admin@Example.com')->assertStatus(401);
        $this->api('admin@example.com')->assertStatus(401);

        $this->api('admin@example.com', self::PASSWORD)
            ->assertStatus(429)
            ->assertHeader('Retry-After', '60')
            ->assertJson(['retry_after' => 60, 'message' => 'Too many wrong login attempts. Please wait 60 seconds and try again.']);
        $this->assertStringContainsString('60 सेकंड', $this->api('admin@example.com', 'x', '10.0.0.1', ['lang' => 'hi'])->json('message'));
        $this->web('admin@example.com', self::PASSWORD);
        $this->assertGuest();
    }

    public function test_api_login_still_works(): void
    {
        $this->api('admin@example.com', self::PASSWORD)
            ->assertOk()
            ->assertJsonPath('user.email', 'admin@example.com')
            ->assertJsonStructure(['access_token']);
    }

    public function test_unknown_email_gets_the_same_answers(): void
    {
        $this->useUpAttempts('nobody@example.com');
        $this->web('nobody@example.com')
            ->assertSessionHasErrors(['email' => 'Too many wrong login attempts. Please wait 60 seconds and try again.']);
    }

    public function test_other_people_can_still_log_in(): void
    {
        $this->useUpAttempts('colleague@example.com');

        // Same office, different email
        $this->web('admin@example.com', self::PASSWORD)->assertRedirect(route('admin.home'));
        $this->post('/logout');

        // Same email, different address
        $this->useUpAttempts();
        $this->web('admin@example.com', self::PASSWORD, '10.0.0.2')->assertRedirect(route('admin.home'));
    }

    public function test_one_address_cannot_try_many_emails(): void
    {
        for ($i = 0; $i < LoginLimiter::MAX_PER_IP; $i++) {
            $this->api("user{$i}@example.com")->assertStatus(401);

            // A correct login must not reset the count for the whole address
            if ($i === 10) {
                $this->api('admin@example.com', self::PASSWORD)->assertOk();
            }
        }

        $this->api('someone-new@example.com')->assertStatus(429);
        $this->api('someone-new@example.com', 'wrong', '10.0.0.2')->assertStatus(401);

        $this->travel(61)->seconds();
        $this->api('admin@example.com', self::PASSWORD)->assertOk();
    }
}
