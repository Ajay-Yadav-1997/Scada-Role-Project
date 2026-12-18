<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next,string $permission): Response
    {
        //check whether the user is loged in 
        if(!$request->user()){
            abort(401,'UnAuthenticated');
        } 

        //check whether user has required permission
        if(!$request->user()->hasPermission($permission)){
            abort(403,'you do not have permission');
        }
//Allow the request to continue
        return $next($request);
    }
}
