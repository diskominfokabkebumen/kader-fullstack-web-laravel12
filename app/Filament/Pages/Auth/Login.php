<?php

namespace App\Filament\Pages\Auth;

use Filament\Notifications\Notification;
use Filament\Pages\Auth\Login as BaseLogin;
use Filament\Http\Responses\Auth\Contracts\LoginResponse;

class Login extends BaseLogin
{
    protected static string $view = 'filament.pages.auth.login';

    public function authenticate(): ?LoginResponse
    {
        $response = parent::authenticate();

        // Pop-up notifikasi berhasil login
        Notification::make()
            ->title('Berhasil Login')
            ->body('Selamat datang kembali, ' . auth()->user()->name . '!')
            ->success()
            ->send();

        return $response;
    }
}