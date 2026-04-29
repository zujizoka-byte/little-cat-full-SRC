<?php

namespace App\Http\Middleware;

use Illuminate\Cookie\Middleware\EncryptCookies as Middleware;

class EncryptCookies extends Middleware
{
    protected $except = [
        /** Required so axios reads the token from `document.cookie` and sends `X-XSRF-TOKEN` on POST */
        'XSRF-TOKEN',
    ];
}
