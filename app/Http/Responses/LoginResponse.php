<?php

namespace App\Http\Responses;

use Filament\Http\Responses\Auth\LoginResponse as BaseLoginResponse;
use Illuminate\Http\RedirectResponse;

class LoginResponse extends BaseLoginResponse
{
    public function toResponse($request): RedirectResponse
    {
        $user = auth()->user();

        if ($user->hasRole('admin')) {
            return redirect()->intended(filament()->getPanel('admin')->getUrl());
        }

        if ($user->hasRole('technician')) {
            return redirect()->intended(filament()->getPanel('technician')->getUrl());
        }

        return redirect()->intended(filament()->getPanel('user')->getUrl());
    }
}