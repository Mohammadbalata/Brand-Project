<?php

use App\Enums\NotificationType;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

if (!function_exists('authPanelUser')) {
    function authPanelUser(): User
    {
        $user = Filament::auth()->user();

        if (!$user) {
            abort(401);
        }

        return $user;
    }
}


if (!function_exists('checkPermission')) {
    function checkPermission(string $permission): bool
    {
        return authPanelUser()->can($permission);
    }
}


if (!function_exists('sendDatabaseNotification')) {
    /**
     * Send a database notification instantly (Filament v4).
     *
     * @param  mixed  $notifiable  The user or model to notify
     * @param  string $title       Notification title
     * @param  string $body        Notification body
     * @param  string $icon        Heroicon name
     * @param  NotificationType $type        NotificationType type: success, warning, danger, info
     */
    if (! function_exists('sendDatabaseNotification')) {
        function sendDatabaseNotification($notifiables, string $title, string $body, string $icon, NotificationType $type = NotificationType::Success): void
        {
            collect(Arr::wrap($notifiables))->flatten()->each(function ($notifiable) use ($title, $body, $icon, $type) {
                if (! $notifiable instanceof Model || ! method_exists($notifiable, 'notify')) {
                    throw new \InvalidArgumentException('All notifiables must be Eloquent models using the Notifiable trait.');
                }

                // Preserved original notification logic
                $notification = Notification::make()
                    ->title($title)
                    ->body($body)
                    ->icon($icon)
                    ->{$type->value}()
                    ->toDatabase()
                    ->onConnection('sync');

                $notifiable->notify($notification);
            });
        }
    }
}
