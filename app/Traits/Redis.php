<?php

namespace App\Traits;

use Illuminate\Support\Facades\Cache;

trait Redis
{
    /**
     * Summary of cache
     * @param mixed $key
     * @param mixed $data
     * @param mixed $time
     * @return mixed
     */
    public function cache($key, $data, $time = 60 * 60 * 24) //default 24 jam
    {
        if ($this->checkCache($key)) {
            return $this->getCache($key);
        } else {
            return Cache::remember($key, $time, function () use ($data) {
                return $data;
            });
        }
    }

    /**
     * Summary of checkCache
     * @param mixed $key
     * @return bool
     */
    public function checkCache($key)
    {
        return Cache::has($key);
    }

    /**
     * Summary of getCache
     * @param mixed $key
     * @return mixed
     */
    public function getCache($key)
    {
        return Cache::get($key);
    }

    /**
     * Summary of delCache
     * @param mixed $key
     * @return mixed
     */
    public function delCache($key)
    {
        return Cache::forget($key);
    }
}
