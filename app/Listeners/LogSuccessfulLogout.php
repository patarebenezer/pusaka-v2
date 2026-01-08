<?php

namespace App\Listeners;

use App\Traits\Redis;
use Illuminate\Auth\Events\Logout;
use Illuminate\Support\Facades\Cookie;

class LogSuccessfulLogout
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
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle(Logout $event)
    {
        $this->delCache('user_' . $event->user->id);
        $event->user->tokens()->delete();
    }
}
