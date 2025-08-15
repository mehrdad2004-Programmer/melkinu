<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\MelkinuSailingInfoModel;
use App\Models\MelkinuSailingTechInfoModel;
use App\Models\MelkinuSailingReasonsModel;
use App\Models\MelkinuSailingAccessLogsModel;
use App\Models\MelkinuSailingWorkFlowModel;
use App\Models\MelkinuSailingDocsModel;

require_once __DIR__ . "/../../jdf/jdf.php";

class MelkinuSalingController extends Controller
{
    public function register(Request $request){
        try{
            $date = jdate("Y/m/d");
            $time = jdate("H:i:s");
            $code = rand(10000, 99999);

            $all = $request->all();
            $all['date'] = jdate("Y/m/d");
            $all['time'] = jdate("H:i:S");


            switch($request->type){
                case "form1":
                    $all['code'] = rand(10000, 99999);
                    
                    DB::beginTransaction();
                    MelkinuSailingInfoModel::create($all);
                    MelkinuSailingAccessLogsModel::create($all);
                    DB::commit();

                    return response()->json([
                        "msg" => "form 1 was inserted",
                        "statuscode" => 201
                    ], 201);

                case "fomr2":
                    $data = MelkinuSailingInfoModel::where("tr_code", $request->tr_code)->first();

                    if(!$data){
                        return response()->json([
                            "msg" => "tr_code not found in fomr1",
                            "statuscode" => 404
                        ], 404);
                    }

                    //insert data
                    DB::beginTransaction();
                    MelkinuSailingTechInfoModel::create($all);
                    MelkinuSailingAccessLogsModel::create($all);
                    DB::commit();

                    return response()->json([
                        "msg" => "form 2 was inserted", 
                        "statuscode" => 201
                    ], 201);

                case "from3":
                    $data = MelkinuSailingTechInfoModel::where("tr_code", $request->tr_code)->first();

                    if(!$data){
                        return response()->json([
                            "msg" => "tr_code not found in form2",
                            "statuscode" => 404
                        ], 404);
                    }

                    DB::beginTransaction();
                    MelkinuSailingReasonsModel::create($all);
                    MelkinuSailingAccessLogsModel::create($all);
                    DB::commit();

                    return response()->json([
                        "msg" => "form 3 was inserted",
                        "statuscode" => 201
                    ], 201);
            }

        }catch(\Exception $e){
            DB::rollBack();

            return response()->json([
                "err" => $e->getMessage() . " at line " . $e->getLine(),
                "statuscode" => 500
            ], 500);
        }
    }


    public function read(){
        try{
            $data = MelkinuSailingInfoModel::with([
                "sailing_info",
                "tech_info",
                "reason_info",
                "access_info",
                "work_info"
            ])->get();

            if($data->isEmpty()){
                return response()->json([
                    "msg" => "not found",
                    "statuscode" => 404
                ], 404);
            }

            return response()->json([
                "data" => $data,
                "statuscode" => 400
            ], 400);

        }catch(\Exception $e){
            return response()->json([
                "err" => $e->getMessage() . " at line " . $e->getLine(),
                "statuscode" => 500
            ], 500);
        }
    }

    public function refer(Request $request){
        try{
            $all = $request->all();
            $all['date'] = jdate("Y/m/d");
            $all['time'] = jdate("H:i:s");

            DB::beginTransaction();
            MelkinuSailingWorkFlowModel::create($all);
            MelkinuSailingAccessLogsModel::creaet($all);
            DB::commit();
        }catch(\Exception $e){
            DB::rollBack();

            return response()->json([
                "err" => $e->getMessage() . " at line " . $e->getLine(),
                "statuscode" => 500
            ], 500);
        }
    }

    public function delete_refer(Request $request){
        try{
            $deleted = MelkinuSailingWorkFlowModel::where("tr_code", $request->tr_code)->delete();
            if($deleted){
                $all = $request->all();
                $all['date'] = jdate("Y/m/d");
                $all['time'] = jdate("H:i:s");

                MelkinuSailingAccessLogsModel::create($all);

                return response()->json([
                    "msg" => "deleted",
                    "statuscode" => 200
                ], 200);
            }

            return response()->json([
                "msg" => "could not be deleted",
                "statuscode" => 400
            ], 400);
        }catch(\Exception $e){
            return response()->json([
                "err" => $e->getMessage() . " at line " . $e->getLine(),
                "statuscode" => 500
            ], 500);
        }
    }

    public function update(Request $request){
        try{
            //updating form1
            switch($request->type){
                case "form1":
                    MelkinuSailingInfoModel::where("tr_code", $request->tr_code)->update($request->all());
                    
                    $all = $request->all();
                    $all['date'] = jdate("Y/m/d");
                    $all['time'] = jdate("H:i:s");

                    MelkinuSailingAccessLogsModel::create($all);

                    return response()->json([
                        "msg" => "form1 updated",
                        "statuscode" => 200
                    ], 200);

                case "form2":
                    MelkinuSailingTechInfoModel::where("tr_code", $request->tr_code)->update($request->all());

                    $all = $request->all();
                    $all['date'] = jdate("Y/m/d");
                    $all['time'] = jdate("H:i:s");

                    MelkinuSailingAccessLogsModel::create($all);

                    return response()->json([
                        "msg" => "form2 updated",
                        "statuscode" => 200
                    ], 200);

                case "form3":
                    MelkinuSailingReasonsModel::where("tr_code", $request->tr_code)->update($request->all());

                    $all = $request->all();
                    $all['date'] = jdate("Y/m/d");
                    $all['time'] = jdate("H:i:s");

                    MelkinuSailingAccessLogsModel::create($all);

                    return response()->json([
                        "msg" => "form3 updated",
                        "statuscode" => 200
                    ], 200);
            }
        }catch(\Exception $e){
            return response()->json([
                "err" => $e->getMessage() . " at line " . $e->getLine(),
                "statuscode" => 500
            ], 500);
        }
    }

    public function update_status(Request $request){
        try{
            $updated = MelkinuSailingWorkFlowModel::where("tr_code", $request->tr_code)->update([
                "status" => $request->status
            ]);

            if(!$updated){
                return response()->json([
                    "msg" => "not updated",
                    "statuscode" => 400
                ], 400);
            }

            return response()->json([
                "msg" => "updated",
                "statuscode" => 200
            ], 200);
        }catch(\Exception $e){
            return response()->json([
                "err" => $e->getMessage() . " at line " . $e->getLine(),
                "statuscode" => 500
            ], 500);
        }
    }

    public function upload_docs(Request $request){
        try{
            if($request->hasFile("id_card")){
                $file = $request->file("id_card");
                $uploaded = $file->storeAs("sailing_docs/" . $request->tr_code, $request->tr_code . $file->getClientOriginalExtension());

                if(!$uploaded){
                    return response()->json([
                        "msg" => "not uploaded",
                        "statuscode" => 400
                    ], 400);
                }

                $all = $request->all();
                $all['date'] = jdate("Y/m/d");
                $all['time'] = jdate("H:i:s");

                DB::beginTransaction();
                MelkinuSailingDocsModel::create($request->all());   
                MelkinuSailingAccessLogsModel::create($all);
                DB::commit();

                return response()->json([
                    "msg" => "uploaded",
                    "statuscode" => 201
                ], 201);
            }

            return response()->json([
                "msg" => "file not found to upload",
                "statuscode" => 400
            ], 400);
        }catch(\Exception $e){
            DB::rollBack();

            return response()->json([
                "err" => $e->getMessage() . ' at line ' . $e->getLine(),
                "statuscode" => 500
            ], 500);
        }
    }
    

}
