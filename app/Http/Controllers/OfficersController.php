<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\OfficersDocsInfoModel;
use App\Models\OfficersEducationalInfoModel;
use App\Models\OfficersRegAccessLogsInfoModel;
use App\Models\OfficersPersonalInfoModel;
use App\Models\User;

use Exception;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\PersonalAccessToken;

class OfficersController extends Controller
{
    public function register_officer(Request $request){
        try{
            $date = "9999";
            $time = "9999";

            $all = $request->all();
            $all['date'] = $date;
            $all['time'] = $time;
            $all['type'] = "register";

            if($request->hasFile("back_card") && $request->hasFile("front_card") && $request->hasFile("personal_pic")){
                $back = $request->file("back_card");
                $front = $request->file("front_card");
                $personal_pic = $request->file("personal_pic");

                $up_back = $back->storeAs("docs/officers/back", $request->id_no . "." . $back->getClientOriginalExtension());
                $fr_back = $front->storeAs("docs/officers/front", $request->id_no . "." . $front->getClientOriginalExtension());
                $pic = $personal_pic->storeAs("docs/officers/personal_pic", $request->id_no . "." . $personal_pic->getClientOriginalExtension());

                if(!($up_back && $fr_back && $pic)){
                    return response()->json([
                        "msg" => "not uploaded",
                        "statuscode" => 400
                    ], 400);
                }

                DB::beginTransaction();

                OfficersPersonalInfoModel::create($request->all());
                OfficersEducationalInfoModel::create($request->all());
                OfficersDocsInfoModel::create($request->all());
                OfficersRegAccessLogsInfoModel::create($all);

                User::create([
                    "fullname" => $request->fname . ' ' . $request->lname,
                    "username" => $request->id_no,
                    "semat" => "officer",
                    "region" => "nothing",
                    "password" => $request->id_no,
                ]);

                DB::commit();

                return response()->json([
                    "msg" => "inserted",
                    "statuscode" => 201
                ], 201);
            }

            return response()->json([
                "msg" => "files are required",
                "statuscode" => 400
            ], 400);

        }catch(Exception $e){
            DB::rollBack();
            return response()->json([
                "err" => $e->getMessage() . " at line " . $e->getLine(),
                "statuscode" => 500
            ], 500);
        }
    }


    public function update_officer(Request $request){
        try{
            $officers_personal_info = [
                "fname" => $request->fname,
                "lname" => $request->lname,
                "id_no" => $request->id_no,
                "shenasname_no" => $request->shenasname_no,
                "exp_place" => $request->exp_place,
                "birth_date" => $request->birth_date,
                "phone_no" => $request->phone_no,
                "sm_no" => $request->sm_no,
                "telephone_no" => $request->telephone_no,
                "zip_code" => $request->zip_code,
                "friend_no" => $request->friend_no,
                "married_status" => $request->married_status,
                "car_type" => $request->car_type,
            ];

            $officers_educational_info = [
                "courses" => $request->courses,
                "licenses" => $request->licenses,
                "work_places" => $request->work_places,
                "other_jobs" => $request->other_jobs,
                "success" => $request->success,
                "now_job" => $request->now_job,
                "suggested_sallary" => $request->suggested_sallary,
                "how_know_us" => $request->how_know_us,
                "long_collaboration" => $request->long_collaboration,
                "collaboration_fields" => $request->collaboration_fields,
                "when_ready" => $request->when_ready,
                "id_no" => $request->id_no,
            ];

            $officers_docs_info = [
                "front_card" => $request->front_card,
                "back_card" => $request->back_card,
                "personal_pic" => $request->personal_pic,
                "id_no" => $request->id_no
            ];

            $officers_reg_access_logs = [
                "expert" => $request->expert,
                "id_no" => $request->id_no,
                "type" => $request->type,
                "date" => "9999",
                "time" => "1111",
                "type" => "update"
            ];


            DB::beginTransaction();

            OfficersPersonalInfoModel::where("id_no", $request->id_no)->update($officers_personal_info);
            OfficersEducationalInfoModel::where("id_no", $request->id_no)->update($officers_educational_info);
            OfficersDocsInfoModel::where("id_no", $request->id_no)->update($officers_docs_info);
            OfficersRegAccessLogsInfoModel::create($officers_reg_access_logs);

            DB::commit();

            return response()->json([
                "msg" => "updated",
                "statuscode" => 200
            ], 200);


        }catch(Exception $e){
            return response()->json([
                "err" => $e->getMessage() . " at line " . $e->getLine(),
                "statuscode" => 500
            ], 500);
        }
    }

    public function delete_officer(Request $request){
        try{

            User::where("username", $request->id_no)->delete();

            OfficersRegAccessLogsInfoModel::create([
                "expert" => $request->expert,
                "id_no" => $request->id_no,
                "type" => "delete",
                "date" => "9999",
                "time" => "1111"
            ]);

            OfficersPersonalInfoModel::where("id_no", $request->id_no)->update([
                "status" => "-1"
            ]);

            return response()->json([
                "msg" => "user was deleted",
                "statuscode" => 200
            ], 200);


        }catch(Exception $e){
            return response()->json([
                "err" => $e->getMessage() . " at line " . $e->getLine(),
                "statuscode" => 500
            ], 500);
        }
    }

    public function get_data(Request $request){
        try{
            $data = OfficersPersonalInfoModel::with([
                "officers_educational",
                "officers_docs",
                "officers_logs"
            ])->where("status", "1")->get();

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

        }catch(Exception $e){
            return response()->json([
                "err" => $e->getMessage() . " at line " . $e->getLine(),
                "statuscode" => 500
            ], 500);
        }
    }

}
