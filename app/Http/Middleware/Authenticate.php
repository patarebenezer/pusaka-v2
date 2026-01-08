<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            if((explode("/",$request->getRequestUri()))[1]=="admin"||(explode("/",$request->getRequestUri()))[1]=="direktorat"||(explode("/",$request->getRequestUri()))[1]=="ditjen"||(explode("/",$request->getRequestUri()))[1]=="menteri"||(explode("/",$request->getRequestUri()))[1]=="satker"){
                return route('login');
            }else{
                return route('public.login');
            }
        }
    }
}
