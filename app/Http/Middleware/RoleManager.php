<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleManager
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        if(!Auth::check()) {
            return redirect('/login'); // Redirect to home if user does not have the required role
        }
        $authUserRole = Auth::user()->role;

        switch ($role) {
            case 'admin':
                if ($authUserRole == 0) {
                    return $next($request);
                    //return redirect('/admindashboard'); // Redirect to home if user is not an admin
                }
                break;
            case 'seller':
                if ($authUserRole == 1) {
                    return $next($request);
                    //return redirect('/sellerdashboard'); // Redirect to home if user is not a seller
                }
                break;
            case 'user':
                if ($authUserRole == 2) {
                    return $next($request);
                    //return redirect('/dashboard'); // Redirect to home if user is not a regular user
                }
                break;
            // default:
            //     return redirect('/login'); // Redirect to home for any other role
        } 
        
        switch($authUserRole) {
            case 0:
                return redirect()->route('admindashboard'); // Admin dashboard
            case 1:
                return redirect()->route('sellerdashboard'); // Seller dashboard
            case 2:
                return redirect()->route('dashboard'); // User dashboard
        }
        return redirect()-route('login'); // Default redirect if no role matches
    }

}
