<?php

namespace App\Filament\Pages;

use Filament\Actions\Action;
use Filament\Auth\Pages\Login as PagesLogin;
use Illuminate\Contracts\Support\Htmlable;

class Login extends PagesLogin
{

    public function getHeading(): string|Htmlable|null
    {
        return __('app.admin_panel_sawabuild');
    }

    protected function getFormActions(): array
    {
        return [
            ...parent::getFormActions(),

            Action::make('go_to_sawabuild')
                ->label(__('app.sawabuild'))
                ->url('https://sawabuildgaza.com')
                ->link()
        ];
    }
}