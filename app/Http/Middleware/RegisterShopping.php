<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RegisterShopping
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $permissions = User::where("username", $request->username)->first();

        if(!in_array("10", explode(",", $permissions->permission_id))){
            return response()->json([
                "message" => "Access Denied",
                "satatuscode" => 403
            ], 403);
        }
        return $next($request);
    }
}
