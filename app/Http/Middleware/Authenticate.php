<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Request;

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
        $checkout = array_key_exists('checkout', $request->all()) ? $request->checkout : 0;
        if (! $request->expectsJson()) {
            if (Request::is('admin*')) {
                return route('form.login.admin');
            }
            return route('login', ['checkout' => $checkout]);
        }
    }
}
