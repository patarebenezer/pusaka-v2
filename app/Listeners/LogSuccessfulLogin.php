<?php

namespace App\Listeners;

use App\Models\User;
use App\Traits\Redis;
use Illuminate\Auth\Events\Login;

class LogSuccessfulLogin
{
    use Redis;

    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }


    /**
     * Summary of handle
     * @param \Illuminate\Auth\Events\Login $event
     * @return void
     */
    public function handle(Login $event)
    {
        $email = request('email') ?? $event->user->email;
        $password = request('password');

        $user = User::query()
            ->where('email', $email)
            ->first();

        $token = $user->createToken($email)->plainTextToken;

        $this->cache('user_' . $event->user->id, [
            'email' => $email,
            'password' => $password,
            'token' => $token,
        ]);
    }
}
