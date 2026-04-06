<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class Adminauth
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // if(!session()->has('admin_id')){
        //    return redirect('admin/login');
        // }
        // return $next($request);

        if (!Auth::guard('admin')->check()) {
            return redirect('admin/login');
        }
        return $next($request);
    }
}
