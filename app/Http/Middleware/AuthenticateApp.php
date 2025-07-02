<?php

namespace App\Http\Middleware;

use App\Exceptions\AppUnauthenticatedException;
use App\Models\App;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateApp
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     *
     * @throws AppUnauthenticatedException
     */
    public function handle(Request $request, Closure $next): Response
    {
        $appId = $request->header('X-App-ID');
        $appSecret = $request->header('X-App-Secret');

        if (! $appId || ! $appSecret) {
            throw new AppUnauthenticatedException('Missing App Credentials');
        }

        $app = App::where('id', $appId)->first();

        if (! $app || $app->secret !== $appSecret) {
            throw new AppUnauthenticatedException('Invalid App Credentials');
        }

        Auth::setApp($app);

        return $next($request);
    }
}
