<?php

namespace App\Utilities;

use Illuminate\Contracts\Cache\LockProvider;
use Illuminate\Support\Facades\Cache;

class Numbers
{
    /**
     * Runs the callback that takes the next number of a company's records, like transactions and documents.
     * With the numbers lock on, the callbacks of a company run one after another; off, without a cache store
     * that locks, or when the lock is not free in time, the callback runs as it is.
     */
    public static function transaction(string $name, \Closure $callback)
    {
        if (! config('app.numbers.lock')) {
            return $callback();
        }

        $key = 'numbers-' . $name . '-' . company_id();

        // The locks this process holds, so a callback run inside another one does not wait for itself
        $held = app()->bound('numbers.locks') ? app('numbers.locks') : [];

        if (isset($held[$key]) || ! Cache::getStore() instanceof LockProvider) {
            return $callback();
        }

        try {
            $lock = Cache::lock($key, 30);

            $lock->block((int) config('app.numbers.lock_wait', 10));
        } catch (\Throwable $e) {
            return $callback();
        }

        app()->instance('numbers.locks', array_merge($held, [$key => true]));

        try {
            return $callback();
        } finally {
            $held = app('numbers.locks');

            unset($held[$key]);

            app()->instance('numbers.locks', $held);

            $lock->release();
        }
    }
}
