<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request){
        try{
            $user = User::where("username", $request->username)->first();
            if(!$user){
                return response()->json([
                    "msg" => "not found",
                    "statuscode" => "404"
                ], 404);
            }
            if(Hash::check($request->password, $user->password)){

                $roles = $user->getRoles();
                $permissions = $user->getPermissions();

                return response()->json([
                    "msg" => "ok",
                    "token" => $user->createToken("auth_token")->plainTextToken,
                    "statuscode" => 200,
                    "data" => $user,
                    'roles' => $roles,
                    'permissions' => $permissions,
                ], 200);
            }

            return response()->json([
                "msg" => "username or password is incorrect",
                "statuscode" => 400
            ], 400);
        }catch(Exception $e){
            return response()->json([
                "msg" => "server error",
                "error" => $e->getMessage(),
                "statuscode" => 500
            ], 500);
        }
    }

    public function register(Request $request){
        try{
            $data = [
                "fullname" => $request->fullname,
                "username" => $request->username,
                "password" => Hash::make($request->password),
                "semat" => $request->semat,
                "region" => $request->region
            ];

            $inserted = User::create($data);
            if(!$inserted){
                return response()->json([
                    "msg" => "not registered",
                    "statuscode" => 400
                ], 400);
            }
            return response()->json([
                "msg" => "registered",
                "statuscode" => 201
            ], 201);
        }catch(Exception $e){
            return response()->json([
                "msg" => "server error | maybe you are regstring the same username",
                "statuscode" => 500
            ], 500);
        }
    }

    public function logout(Request $request){
        try{
            $request->user()->currentAccessToken()->delete();
            return response()->json([
                "msg" => "loged out",
                "statuscode" => 200
            ], 200);
        }catch(Exception $e){
            return response()->json([
                "error" => $e->getMessage() . " at line " . $e->getLine(),
                "statuscode" => 500
            ], 500);
        }
    }
}
