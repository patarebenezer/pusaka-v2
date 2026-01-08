<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RedirectByRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle()
    {
        $user = auth()->user();

        if (!$user->level) {
            return redirect('/');
        }

        if ($user->level == 'registered' || $user->level == 'pegawai') {
            return redirect('/profile');
        }

        return redirect($user->level);
    }
}
