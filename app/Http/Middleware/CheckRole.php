<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

use function PHPUnit\Framework\matches;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if(! in_array($user->role, $roles, true)){
            $redirectRoute = match($user->role) {
                'admin' => 'admin.dashboard',
                'producer' => 'producer.dashboard',
                'client' => 'client.dashboard',

            };
            return redirect()->route( $redirectRoute);
        }

        return $next($request);
    }
}
