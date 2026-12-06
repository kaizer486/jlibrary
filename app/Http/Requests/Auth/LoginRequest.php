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

        // Expect CODE/first/last
        $parts = explode('/', $identity);

        if (count($parts) !== 3) {
            throw ValidationException::withMessages([
                'login_identity' => 'Format must be: CODE/firstname/lastname (e.g. SJUT/baraka/samwel)',
            ]);
        }

        [$code, $firstName, $lastName] = array_map('trim', $parts);

        if ($code === '' || $firstName === '' || $lastName === '') {
            throw ValidationException::withMessages([
                'login_identity' => 'All three parts are required: CODE/firstname/lastname',
            ]);
        }

        $user = \App\Models\User::findByInstitutionLogin($code, $firstName, $lastName);

        if (!$user) {
            throw ValidationException::withMessages([
                'login_identity' => 'No account found for that institution code and name.',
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