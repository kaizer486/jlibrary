<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Institution login uses login_identity, email login uses email
        if ($this->has('login_identity')) {
            return [
                'login_identity' => ['required', 'string'],
                'password' => ['required', 'string'],
            ];
        }

        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $credentials = $this->has('login_identity')
            ? $this->institutionCredentials()
            : $this->emailCredentials();

        if (!Auth::attempt($credentials, $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                $this->has('login_identity') ? 'login_identity' : 'email' => trans('auth.failed'),
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Email-path credentials (main login page).
     */
    protected function emailCredentials(): array
    {
        return [
            'email' => $this->string('email')->lower()->toString(),
            'password' => $this->string('password')->toString(),
        ];
    }

    /**
     * Institution-path credentials: "CODE/first/last" + password.
     * Resolves the identity to a user record, then returns [email, password]
     * so Auth::attempt() works uniformly.
     */
    protected function institutionCredentials(): array
{
    $identity = trim((string) $this->input('login_identity'));

    // Split on first '/' to get the code
    $firstSlashPos = strpos($identity, '/');
    if ($firstSlashPos === false) {
        throw ValidationException::withMessages([
            'login_identity' => 'Format must be CODE/REGNUMBER or CODE/firstname/lastname',
        ]);
    }

    $code = substr($identity, 0, $firstSlashPos);
    $remainder = substr($identity, $firstSlashPos + 1);

    if ($code === '' || $remainder === '') {
        throw ValidationException::withMessages([
            'login_identity' => 'Both the institution code and the registration number (or name) are required.',
        ]);
    }

    // Now split remainder: could be "2024/1547" (reg) or "baraka/samwel" (name)
    $parts = explode('/', $remainder);

    if (count($parts) === 1) {
        // Only one part — try as reg number or single name
        $user = \App\Models\User::findByInstitutionLogin($code, $parts[0], null);
    } elseif (count($parts) === 2) {
        // Two parts — try as reg number (e.g. 2024/1547) OR first/last name
        $user = \App\Models\User::findByInstitutionLogin($code, $parts[0], $parts[1]);
    } else {
        throw ValidationException::withMessages([
            'login_identity' => 'Format must be CODE/REGNUMBER or CODE/firstname/lastname',
        ]);
    }

    if (!$user) {
        throw ValidationException::withMessages([
            'login_identity' => 'No account found for that institution code and identity.',
        ]);
    }

    return [
        'email' => $user->email,
        'password' => $this->string('password')->toString(),
    ];
}
    public function ensureIsNotRateLimited(): void
    {
        if (!RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            $this->has('login_identity') ? 'login_identity' : 'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    public function throttleKey(): string
    {
        $key = $this->has('login_identity')
            ? $this->string('login_identity')
            : $this->string('email');

        return Str::transliterate(Str::lower($key) . '|' . $this->ip());
    }
}