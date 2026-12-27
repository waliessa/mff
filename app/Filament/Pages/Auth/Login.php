<?php

namespace App\Filament\Pages\Auth;

use App\Models\User;
use App\Services\TurnstileService;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Facades\Filament;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class Login extends BaseLogin
{
    protected string $view = 'filament.pages.auth.login';

    protected static string $layout = 'filament.pages.auth.login-layout';

    public ?string $turnstileToken = null;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getEmailFormComponent(),
                $this->getPasswordFormComponent(),
                $this->getRememberFormComponent(),
                View::make('filament.pages.auth.partials.turnstile')
                    ->visible(fn (): bool => $this->shouldRenderTurnstile()),
            ]);
    }

    public function shouldRenderTurnstile(): bool
    {
        return app(TurnstileService::class)->shouldRenderWidget();
    }

    public function getTurnstileSiteKey(): ?string
    {
        return app(TurnstileService::class)->resolveSiteKey();
    }

    public function authenticate(): ?LoginResponse
    {
        $turnstile = app(TurnstileService::class);

        if ($turnstile->shouldVerify()) {
            $result = $turnstile->verify(
                token: $this->turnstileToken,
                ip: request()->ip(),
            );

            if (! $result['success']) {
                $this->turnstileToken = null;
                $this->dispatch('reset-turnstile');

                throw ValidationException::withMessages([
                    'turnstileToken' => $result['message'],
                ]);
            }
        }

        try {
            return parent::authenticate();
        } catch (ValidationException $exception) {
            if ($turnstile->shouldVerify()) {
                $this->turnstileToken = null;
                $this->dispatch('reset-turnstile');
            }

            throw $exception;
        }
    }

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
