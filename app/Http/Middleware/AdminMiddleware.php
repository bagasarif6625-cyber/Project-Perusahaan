<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $adminUser = User::find($request->session()->get('admin_user_id'));

        if (! $adminUser) {
            $request->session()->forget('admin_user_id');

            return redirect()->route('admin.login');
        }

        View::share('adminUser', $adminUser);

        return $next($request);
    }
}
