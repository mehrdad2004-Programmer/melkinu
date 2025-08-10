<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KartablNotifModel;

require_once __DIR__ . "/../../jdf/jdf.php";
class KartablController extends Controller
{
    public function register(Request $request){
        $data = [
            "sender" => $request->sender,
            "content" => $request->content,
            "date" => jdate("Y/m/d"),
            "time" => jdate("H:i:s")
        ];

        $inserted = KartablNotifModel::create($data);
        
        if(!$inserted){
            return response()->json([
                "msg" => "not inserted",
                "statuscode" => 400
            ], 400); 
        }

        return response()->json([
            "msg" => "inserted",
            "statuscode" => 201
        ], 201);
    }

    public function fetchData(){
        $data = KartablNotifModel::orderBy("id", "desc")->take(5)->get();

        if($data->isEmpty()){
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

    public function deleteData(Request $request){
        $deleted = KartablNotifModel::where("id", $request->id)->delete();

        if(!$deleted){
            return response()->json([
                "msg" => "deleted",
                "statuscode" => 400
            ], 400);
        }

        return response()->json([
            "msg" => "deleted",
            "statuscode" => 200
        ], 200);
    }
}
