<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class AuthController {
 public function login(Request $request){
 $credentials=$request->validate(['email'=>'required|email','password'=>'required|string']);
 if (!$token=auth('api')->attempt($credentials)) return response()->json(['message'=>'Invalid credentials.'],401);
 return response()->json(['access_token'=>$token,'token_type'=>'bearer','expires_in'=>auth('api')->factory()->getTTL()*60]);
 }
 public function me(){ return response()->json(['data'=>auth('api')->user()]); }
 public function logout(){ auth('api')->logout(); return response()->json(['message'=>'Logout berhasil.']); }
}
