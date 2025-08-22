<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PermissionsModel;
use App\Models\RolesModel;

class GuardController extends Controller
{
    public function getPermissions(){
        $data = PermissionsModel::all();

        if(!$data){
            return response()->json([
                "msg" => "not found",
                "statuscode" => 404
            ], 404);
        }

        return response()->json([
            "data" => $data,
            "statuscode" => 200
        ], 200);
    }

    public function getRoles(){
        $data = RolesModel::all();

        if(!$data){
            return response()->json([
                "msg" => "not found",
                "statuscode" => 404
            ], 404);
        }

        return response()->json([
            "data" => $data,
            "statuscode" => 200
        ], 200);
    }
}
