<?php

namespace App\Http\Controllers;

use App\Models\MelkinuAccessLogsShoppingModel;
use App\Models\MelkinuReferLogsShoppingModel;
use App\Models\MelkinuShoppingDetailsModel;
use App\Models\MelkinuShoppingDocsModel;
use App\Models\MelkinuShoppingInfoModel;
use App\Models\MelkinuShoppingTechInfoModel;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

require_once __DIR__ . "/../../jdf/jdf.php";

class ShoppingController extends Controller
{
    public function tr_generator()
    {
        $last_tr = MelkinuShoppingInfoModel::orderBy("id", "desc")->first();
        $code = $last_tr ? (integer)$last_tr->tr_code + 1 : 1000;
        return $code;
    }
    public function register(Request $request)
    {
        try {
            DB::beginTransaction();

            $tr_code = $this->tr_generator();

            $data = $request->all();
            $data['date'] = jdate("Y/m/d");
            $data['time'] = jdate("H:i:s");
            $data['ip_address'] = $request->ip();
            $data['user_agent'] = $request->userAgent();

            $inserted = collect();
            switch ($request->type) {
                case "form1":
                    $data['tr_code'] = $tr_code;
                    MelkinuShoppingInfoModel::create($data);
                    MelkinuAccessLogsShoppingModel::create($data);
                    DB::commit();
                    return response()->json([
                        "msg" => "inserted",
                        "tr_code" => $tr_code,
                        "statuscode" => 201
                    ], 201);
                case "form2":
                    $found = MelkinuShoppingInfoModel::where("tr_code", $request->tr_code)->first();
                    if (!$found) {
                        return response()->json([
                            "msg" => "tr_code not found in shopping_info",
                            "statuscode" => 404
                        ], 404);
                    }
                    MelkinuShoppingTechInfoModel::create($data);
                    MelkinuAccessLogsShoppingModel::create($data);
                    DB::commit();
                    return response()->json([
                        "msg" => "inserted",
                        "statuscode" => 201
                    ], 201);
                case "form3":
                    $found = MelkinuShoppingTechInfoModel::where("tr_code", $request->tr_code)->first();
                    if (!$found) {
                        return response()->json([
                            "msg" => "tr_code not found in shopping_details",
                            "statuscode" => 404
                        ], 404);
                    }
                    MelkinuShoppingDetailsModel::create($data);
                    MelkinuAccessLogsShoppingModel::create($data);
                    DB::commit();
                    return response()->json([
                        "msg" => "inserted",
                        "statuscode" => 201
                    ], 201);
                default:
                    return response()->json([
                        "msg" => "form has not been defined",
                        "statuscode" => 400
                    ], 400);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                "error" => $e->getMessage() . " at line " . $e->getLine(),
                "statuscode" => 500
            ], 500);
        }
    }

    public function fetchData(){
        try{
            $data = MelkinuShoppingInfoModel::with([
                "shopping_tech",
                "shopping_details",
                "shopping_docs",
                "shopping_refer",
                "shopping_access"
            ])->get();

            if($data->isEmpty()){
                return response()->json([
                    "msg" => "no rows found",
                    "statuscode" =>404
                ], 404);
            }

            return response()->json([
                "data" => $data,
                "statuscode" => 200
            ], 200);
        }catch(\Exception $e){
            return response()->json([
                "error" => $e->getMessage() . " at line " .  $e->getLine(),
                'statuscode' => 500
            ], 500);
        }
    }

    public function updateStatus(Request $request){
        try{
            $updated = MelkinuAccessLogsShoppingModel::where("tr_code", $request->tr_code)->update(
                $request->all()
            );

            if(!$updated){
                return response()->json([
                    "msg" => "could not be updated",
                    "statuscode" => 400
                ], 400);
            }

            return response()->json([
                "msg" => "updated",
                "statuscode" => 200
            ], 200);
        }catch(\Exception $e){
            return response()->json([
                "error" => $e->getMessage() .  " at line " . $e->getLine(),
                "statuscode" => 500
            ], 500);
        }
    }

    public function refer(Request $request){
        try{
            $inserted = MelkinuReferLogsShoppingModel::create($request->all());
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
        }catch(\Exception $e){
            return response()->json([
                "err" => $e->getMessage() . " at line " . $e->getLine(),
                "statuscode" => 500
            ], 500);
        }
    }

    public function uploadDocs(Request $request){
        try{
            $data = $request->all();
            $flag = true;
            $data['date'] = jdate("Y/m/d");
            $data['time'] = jdate("H:i:s");
            $data['ip_address'] = $request->ip();
            $data['user_agent'] = $request->userAgent();

            foreach(array_keys($data) as $item){
                if($request->hasFile($item)){
                    $file = $request->file($item);
                    $uploaded = $file->storeAs($data[$item], $data['tr_code'] . "." . $file->getClientOriginalExtension());
                    if(!$uploaded){
                        $flag = false;
                        break;
                    }
                }
            }
            if(!$flag){
                return response()->json([
                    "msg" => "not uploaded",
                    "statuscode" => 400
                ], 400);
            }

            DB::beginTransaction();

            MelkinuShoppingDocsModel::create($data);
            MelkinuAccessLogsShoppingModel::create($data);

            DB::commit();
            
            return response()->json([
                "msg" => "inserted",
                "statuscode" => 201
            ], 201);

        }catch(\Exception $e){
            return response()->json([
                "error" => $e->getMessage() . " at line " . $e->getLine(),
                "statuscode" => 500
            ], 500);
        }
    }
}
