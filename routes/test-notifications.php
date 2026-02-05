<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;
use Filament\Notifications\Notification;

Route::get('/test-notification', function () {
    $user = User::first();

    if (!$user) {
        return response()->json(['error' => 'No user found'], 404);
    }

    // Test 1: Standard Laravel notification
    try {
        $user->notify(new class extends \Illuminate\Notifications\Notification {
            public function via($notifiable)
            {
                return ['database'];
            }

            public function toArray($notifiable)
            {
                return [
                    'title' => 'Laravel Standard Notification',
                    'message' => 'This is a test'
                ];
            }
        });

        $laravelCount = $user->notifications()->count();
    } catch (\Exception $e) {
        $laravelError = $e->getMessage();
    }

    // Test 2: Filament notification
    try {
        Notification::make()
            ->title('Filament Test Notification')
            ->body('Testing Filament notification system')
            ->sendToDatabase($user);

        $filamentCount = $user->fresh()->notifications()->count();
    } catch (\Exception $e) {
        $filamentError = $e->getMessage();
    }

    return response()->json([
        'user' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
        ],
        'tests' => [
            'laravel' => [
                'success' => !isset($laravelError),
                'error' => $laravelError ?? null,
                'count' => $laravelCount ?? 0,
            ],
            'filament' => [
                'success' => !isset($filamentError),
                'error' => $filamentError ?? null,
                'count' => $filamentCount ?? 0,
            ],
        ],
        'total_notifications' => $user->fresh()->notifications()->count(),
        'latest_notifications' => $user->fresh()->notifications()->latest()->take(5)->get(),
    ]);
});
