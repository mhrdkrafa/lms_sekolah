<?php

namespace App\Http\Responses;

use Filament\Auth\Http\Responses\Contracts\LoginResponse as LoginResponseContract;
use Illuminate\Http\RedirectResponse;
use Livewire\Features\SupportRedirects\Redirector;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request): RedirectResponse | Redirector
    {
        $user = auth()->user();

        if ($user->hasRole(['super_admin', 'admin'])) {
            return redirect()->to('/admin');
        }

        if ($user->hasRole('teacher')) {
            return redirect()->to('/teacher');
        }

        if ($user->hasRole('student')) {
            return redirect()->to('/student');
        }

        if ($user->hasRole('parent')) {
            return redirect()->to('/parent');
        }

        return redirect()->to(config('filament.path'));
    }
}
