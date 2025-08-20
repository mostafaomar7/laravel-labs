<?php

namespace App\Http\Middleware;

use Closure;
use Exception;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminsOnly
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $someCondition = true; // Replace with actual condition to check if user is admin
        if($someCondition){
            // Logic for admin users, e.g., redirect or allow access
            return $next($request);
        } else {
            // Logic for non-admin users, e.g., redirect to home or show an error
            throw new Exception('Access denied. Admins only.');
        }
    }
}
