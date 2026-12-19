<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next,string $role): Response
    {
        if(!$request->user()){
            return redirect()->route('login');
        }

        if(!$request->user()->hasRole($role)){
            abort('401','you are not authorized to access this page');
        }

        return $next($request);
    }
}
