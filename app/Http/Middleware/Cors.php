<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Cors
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $origins = ["https://vruta.dfsoft.mx", "http://localhost:8100", "http://localhost"];
        $response = $next($request)
        ->header("Access-Control-Allow-Origin", "*")
        //->header("Access-Control-Allow-Origin", $origins)
        //->header("Access-Control-Allow-Credentials", "true")
        ->header("Access-Control-Allow-Methods", 'GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS')
        ->header("Access-Control-Allow-Headers", "Origin, X-Requested-With, Content-Type, Accept, Authorization");

        return $response;
    }
}
