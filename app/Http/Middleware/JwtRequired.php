<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;
class JwtRequired {
 public function handle(Request $request,Closure $next){
 if (!$request->bearerToken()) return response()->json(['message'=>'Unauthenticated.'],401);
 try { $user=auth('api')->setToken($request->bearerToken())->user(); }
 catch(JWTException $e){ return response()->json(['message'=>'Token is invalid.'],401); }
 if (!$user) return response()->json(['message'=>'Token is invalid.'],401);
 return $next($request);
 }
}
