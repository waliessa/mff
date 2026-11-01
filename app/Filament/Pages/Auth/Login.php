<?php

namespace App\Filament\Pages\Auth;

use App\Models\User;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class Login extends BaseLogin
{
    protected string $view = 'filament.pages.auth.login';

    protected static string $layout = 'filament.pages.auth.login-layout';

    /**
     * Throw failure validation exception with specific guidance if credentials were correct
     * but panel access was denied due to missing role/permission or account deactivation.
     */
    protected function throwFailureValidationException(): never
    {
        $email = $this->data['email'] ?? null;
        $password = $this->data['password'] ?? null;

        if ($email && $password) {
            $user = User::where('email', $email)->first();

            if ($user && Hash::check($password, $user->password)) {
                if (! $user->is_active) {
                    throw ValidationException::withMessages([
                        'data.email' => 'This account has been deactivated. Please contact an administrator.',
                    ]);
                }

                if (! $user->canAccessPanel(Filament::getCurrentOrDefaultPanel())) {
                    throw ValidationException::withMessages([
                        'data.email' => 'This account is not authorized to access the administration panel. Please assign an administrative role (Super Admin, Admin, Manager, Editor) or the "access_admin_panel" permission.',
                    ]);
                }
            }
        }

        parent::throwFailureValidationException();
    }
}
