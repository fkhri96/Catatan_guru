<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use PhpParser\Node\Stmt\Else_;

class isLogin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() ) {
             return redirect('dashboard')->with('success', 'Anda Sudah Login.');
        }else{
             return $next($request);
        }


    }
}
