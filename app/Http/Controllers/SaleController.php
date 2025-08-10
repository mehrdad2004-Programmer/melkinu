<?php

namespace App\Http\Controllers;

use App\Models\MelkinouReferLogsModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

use App\Models\MelkinouLandInfoModel;
use App\Models\MelkinouTechInfoModel;
use App\Models\MelkinouSaleInfoModel;
use App\Models\MelkinouSalingAccessLogs;
use Illuminate\Support\Facades\DB;

require_once __DIR__ . "../../../jdf/jdf.php";

class SaleController extends Controller
{
    public function tr_generator(){
        $last_tr = MelkinouLandInfoModel::orderBy("id", "desc")->first();
        $code = $last_tr ? $last_tr->tr_code + 1 : 1000;
        return $code;
    }
    public function register(Request $request)
    {
        try {
            DB::beginTransaction();

            $data = $request->all();
            $data['date'] = jdate("Y/m/d");
            $data['time'] = jdate("H:i:s");
            $data['ip_address'] = $request->ip();
            $data['user_agent'] = $request->userAgent();

            switch ($request->type) {
                case "form1":
                    $data['tr_code'] = $this->tr_generator();
                    $inserted1 = MelkinouLandInfoModel::create($data);
                    if (!$inserted1) {
                        return response()->json([
                            "msg" => "not inserted",
                            "statuscode" => 400
                        ], 400);
                    }
                    MelkinouSalingAccessLogs::create($data);
                    DB::commit();
                    $fresh = MelkinouLandInfoModel::with([
                        "techInfo",
                        "saleInfo"
                    ])->get();

                    return response()->json([
                        "msg" => "inserted",
                        "tr_code" => $data['tr_code'],
                        "statuscode" => 201
                    ], 201);
                case "form2":
                    $data['tr_code'] = $request->tr_code;
                    $found = MelkinouLandInfoModel::where("tr_code", $data['tr_code'])->first();
                    if (!$found) {
                        return response()->json([
                            "msg" => "tr_code not found",
                            "statuscode" => 404
                        ], 404);
                    }
                    $inserted2 = MelkinouTechInfoModel::create($data);
                    if (!$inserted2) {
                        return response()->json([
                            "msg" => "not inserted",
                            "statauscode" => 400
                        ], 400);
                    }
                    DB::commit();
                    MelkinouSalingAccessLogs::create($data);
                    $fresh = MelkinouLandInfoModel::with([
                        "techInfo",
                        "saleInfo"
                    ])->get();

                    return response()->json([
                        "msg" => "inserted",
                        "statuscode" => 201
                    ], 201);
                case "form3":
                    $data['tr_code'] = $request->tr_code;
                    $found = MelkinouTechInfoModel::where("tr_code", $data['tr_code'])->first();
                    if (!$found) {
                        return response()->json([
                            "msg" => "not found",
                            "statuscode" => 404
                        ], 404);
                    }
                    $inserted3 = MelkinouSaleInfoModel::create($data);
                    if (!$inserted3) {
                        return response()->json([
                            "msg" => "inserted",
                            "statuscode" => 400
                        ], 400);
                    }
                    DB::commit();
                    MelkinouSalingAccessLogs::create($data);
                    $fresh = MelkinouLandInfoModel::with([
                        "techInfo",
                        "saleInfo"
                    ])->get();

                    return response()->json([
                        "msg" => "inserted",
                        "statuscode" => 201
                    ], 201);
                default:
                    return response()->json([
                        "msg" => "no type was found, please detemine type of froms",
                        "statuscode" => 400
                    ], 400);
            }
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                "error" => $e->getMessage() . " at line " . $e->getLine(),
                "statuscode" => 500
            ], 500);
        }
    }

    public function fetchData(){
        try {
            $data = MelkinouLandInfoModel::with([
                "techInfo",
                "saleInfo"
            ])
            ->orderBy("id", "desc")
            ->get();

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
        }catch (\Exception $e){
            return response()->json([
                "error" => $e->getMessage() . " at line " . $e->getLine(),
                "statuscode" => 500
            ], 500);
        }
    }

    public function refer(Request $request){
        try{
            $data = $request->all();
            $data['date'] = jdate("Y/m/d");
            $data['time'] = jdate("H:i:s");

            $inserted = MelkinouReferLogsModel::create($data);
            if(!$inserted){
                return response()->json([
                    "msg" => "could not be inserted",
                    "statuscode" => 400
                ], 400);
            }
            return response()->json([
                "msg" => "referred successfully",
                "statuscode" => 201
            ], 201);
        }catch(\Exception $e){
            return response()->json([
                "error" => $e->getMessage() . " at line " . $e->getLine(),
                "statuscode" => 500
            ], 500);
        }
    }

    public function updateStatus(Request $request){
        $updated = MelkinouSalingAccessLogs::where("tr_code", $request->tr_code)->update($request->all());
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
    }

    public function uploadSaleDocs(Request $request)
    {
        try {
            $doc_files = [
                "national_card",
                "sanad",
            ];
            $flag = true;
            foreach ($doc_files as $item) {
                if ($request->hasFile($item)) {
                    $file = $request->file($item);
                    $uploaded = $file->storeAs("$item", $request->tr_code . "." . $file->getClientOriginalExtension());

                    if (!$uploaded) {
                        $flag = false;
                        break;
                    }
                } else {
                    return response()->json([
                        "msg" => "file not found",
                        "statuscode" => 404
                    ], 404);
                }
            }
            if (!$flag) {
                return response()->json([
                    "msg" => "not uploaded",
                    "statuscode" => 400
                ], 400);
            }

            $data = $request->all();
            foreach ($doc_files as $item) {
                unset($data[$item]);
            }
            $data['date'] = jdate("Y/m/d");
            $data['time'] = jdate("H:i:s");
            $data['tr_code'] = $request->tr_code;

            MelkinuSaleDocs::create($data);

            return response()->json([
                "msg" => "uploaded",
                "statuscode" => 201
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                "msg" => "error",
                "error" => $e->getMessage() . " at line " . $e->getLine(),
                "statuscode" => 500
            ], 500);
        }
    }
}
