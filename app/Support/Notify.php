<?php

namespace App\Support;

use App\Models\User;
use App\Models\UserNotification;

class Notify
{
    public static function user(User|int|null $user, string $title, string $message, ?string $url = null, string $type = 'info'): void
    {
        if (! $user) {
            return;
        }

        UserNotification::create([
            'user_id' => $user instanceof User ? $user->id : $user,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'url' => $url,
        ]);
    }

    public static function admins(string $title, string $message, ?string $url = null, string $type = 'info'): void
    {
        User::where('role', 'admin')
            ->where('is_active', true)
            ->pluck('id')
            ->each(fn ($id) => self::user($id, $title, $message, $url, $type));
    }
}
