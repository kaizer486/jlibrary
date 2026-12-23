<?php

namespace App\Services;

use App\Models\Book;
use App\Models\BookAccess;
use App\Models\BookTrustedDevice;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class DeviceTrackerService
{
    public const COOKIE_NAME = 'jlib_device';
    public const MAX_DEVICES = 2;
    public const COOKIE_MINUTES = 60 * 24 * 365; // 1 year

    /** Get the device token from the cookie, or create + queue one. */
    public function getOrCreateToken(Request $request): string
    {
        $token = $request->cookie(self::COOKIE_NAME);

        if (!$token || strlen($token) < 16) {
            $token = (string) Str::uuid();
            Cookie::queue(self::COOKIE_NAME, $token, self::COOKIE_MINUTES);
        }

        return $token;
    }

    /** Try to read current token without creating a new one. */
    public function peekToken(Request $request): ?string
    {
        $token = $request->cookie(self::COOKIE_NAME);
        return ($token && strlen($token) >= 16) ? $token : null;
    }

    public function isTrusted(int $userId, int $bookId, string $token): bool
    {
        return BookTrustedDevice::where('user_id', $userId)
            ->where('book_id', $bookId)
            ->where('device_token', $token)
            ->exists();
    }

    public function countTrusted(int $userId, int $bookId): int
    {
        return BookTrustedDevice::where('user_id', $userId)
            ->where('book_id', $bookId)
            ->count();
    }

    /** Register (trust) a device for this user+book. Returns the row, or null if limit reached. */
    public function register(User $user, Book $book, string $token, Request $request): ?BookTrustedDevice
    {
        $existing = BookTrustedDevice::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->where('device_token', $token)
            ->first();

        if ($existing) {
            $existing->update(['last_used_at' => now()]);
            return $existing;
        }

        if ($this->countTrusted($user->id, $book->id) >= self::MAX_DEVICES) {
            return null;
        }

        $ua = substr((string) $request->header('User-Agent', ''), 0, 255);

        return BookTrustedDevice::create([
            'user_id'      => $user->id,
            'book_id'      => $book->id,
            'device_token' => $token,
            'device_label' => $this->guessDeviceLabel($ua),
            'ip_hash'      => hash('sha256', (string) $request->ip()),
            'user_agent'   => $ua,
            'last_used_at' => now(),
        ]);
    }

    public function touch(BookTrustedDevice $device): void
    {
        $device->update(['last_used_at' => now()]);
    }

    public function revoke(int $userId, int $bookId, string $token): void
    {
        BookTrustedDevice::where('user_id', $userId)
            ->where('book_id', $bookId)
            ->where('device_token', $token)
            ->delete();
    }

    public function revokeAll(int $userId, int $bookId): void
    {
        BookTrustedDevice::where('user_id', $userId)
            ->where('book_id', $bookId)
            ->delete();

        BookAccess::where('user_id', $userId)
            ->where('book_id', $bookId)
            ->update(['current_device_token' => null]);
    }

    /** Mark device as the currently active reader for this book (kicks old active device). */
    public function setActiveDevice(BookAccess $access, string $token): void
    {
        $access->update(['current_device_token' => $token]);
    }

    public function isActiveDevice(BookAccess $access, string $token): bool
    {
        return $access->current_device_token === null
            || $access->current_device_token === $token;
    }

    public function devicesFor(int $userId, int $bookId)
    {
        return BookTrustedDevice::where('user_id', $userId)
            ->where('book_id', $bookId)
            ->orderByDesc('last_used_at')
            ->get();
    }

    private function guessDeviceLabel(string $ua): string
    {
        if ($ua === '') return 'Unknown device';
        if (stripos($ua, 'iPhone') !== false) return 'iPhone';
        if (stripos($ua, 'iPad') !== false) return 'iPad';
        if (stripos($ua, 'Android') !== false) return 'Android device';
        if (stripos($ua, 'Windows') !== false) return 'Windows PC';
        if (stripos($ua, 'Macintosh') !== false) return 'Mac';
        if (stripos($ua, 'Linux') !== false) return 'Linux';
        return 'Unknown device';
    }
}