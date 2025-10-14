<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Filament\Facades\Filament;

class RedirectToProperPanelMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check()) {
            $user = auth()->user();
            $currentPanel = Filament::getCurrentPanel()?->getId();

            if ($user->hasRole('admin') && $currentPanel !== 'admin') {
                return redirect(filament()->getPanel('admin')->getUrl());
            }

            if ($user->hasRole('technician') && $currentPanel !== 'technician') {
                return redirect(filament()->getPanel('technician')->getUrl());
            }

            if ($user->hasRole('user') && $currentPanel !== 'user') {
                return redirect(filament()->getPanel('user')->getUrl());
            }
        }

        return $next($request);
    }
}