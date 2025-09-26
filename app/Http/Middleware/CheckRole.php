<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string  $role
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $role)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();

        // Check if user has the required role
        switch ($role) {
            case 'admin':
                if (!($user instanceof \App\Models\User)) {
                    return redirect('/')->with('error', 'Sizda admin huquqi yo\'q');
                }
                break;
                
            case 'teacher':
                if (!($user instanceof \App\Models\Teacher)) {
                    return redirect('/')->with('error', 'Sizda o\'qituvchi huquqi yo\'q');
                }
                break;
                
            case 'client':
                if (!($user instanceof \App\Models\Client)) {
                    return redirect('/')->with('error', 'Sizda talaba huquqi yo\'q');
                }
                break;
                
            default:
                return redirect('/')->with('error', 'Noto\'g\'ri rol');
        }

        return $next($request);
    }
}