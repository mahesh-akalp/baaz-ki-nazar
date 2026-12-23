<?php

namespace App\Services;

use App\Helpers\PortalLang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

/**
 * Limits wrong password attempts. The web login and the API login share the same counts.
 *
 * The counts are kept in the default cache store, so CACHE_STORE must be one that lasts
 * between requests (database, file or redis; not array or null).
 */
class LoginLimiter
{
    /** Wrong attempts allowed for one email address from one IP address. */
    public const MAX_PER_EMAIL = 5;

    /** Wrong attempts allowed from one IP address for all emails. Higher, because an office shares one IP address. */
    public const MAX_PER_IP = 30;

    /** Wrong attempts are counted over this many seconds. */
    public const COUNT_SECONDS = 900;

    /** Waiting time in seconds after too many wrong attempts. */
    public const WAIT_SECONDS = 60;

    private string $emailKey;
    private string $ipKey;

    public function __construct(Request $request)
    {
        // Treat "Admin@..." and look-alike letters as the same email, as MySQL does. The hash keeps
        // emails out of the cache and the key short.
        $email = Str::transliterate(Str::lower(trim((string) $request->input('email'))));

        $this->emailKey = 'login:email:' . sha1($email . '|' . $request->ip());
        $this->ipKey = 'login:ip:' . sha1((string) $request->ip());
    }

    /**
     * Call before checking the password. Returns the seconds left to wait, or 0 if the attempt may go ahead.
     * The attempt is counted here, so that many requests at the same moment can't get past the limit.
     */
    public function start(): int
    {
        $wait = max($this->secondsLeft($this->emailKey), $this->secondsLeft($this->ipKey));
        if ($wait > 0) {
            return $wait;
        }

        foreach ($this->limits() as $key => $max) {
            if (RateLimiter::hit($key, self::COUNT_SECONDS) > $max) {
                $this->lock($key);
                return self::WAIT_SECONDS;
            }
        }

        return 0;
    }

    /** Call after a wrong password. */
    public function failed(): void
    {
        foreach ($this->limits() as $key => $max) {
            if (RateLimiter::attempts($key) >= $max) {
                $this->lock($key);
            }
        }
    }

    /** Call after a correct login. Other wrong attempts from the same IP address stay counted. */
    public function succeeded(): void
    {
        RateLimiter::clear($this->emailKey);
        RateLimiter::decrement($this->ipKey, self::COUNT_SECONDS);
    }

    public static function message(int $seconds, ?string $lang = null): string
    {
        return str_replace(':seconds', (string) $seconds, PortalLang::t('login_too_many_attempts', $lang));
    }

    private function limits(): array
    {
        return [$this->emailKey => self::MAX_PER_EMAIL, $this->ipKey => self::MAX_PER_IP];
    }

    private function secondsLeft(string $key): int
    {
        return RateLimiter::tooManyAttempts($key . ':wait', 1)
            ? max(1, RateLimiter::availableIn($key . ':wait'))
            : 0;
    }

    private function lock(string $key): void
    {
        RateLimiter::hit($key . ':wait', self::WAIT_SECONDS);
        RateLimiter::clear($key);
    }
}
