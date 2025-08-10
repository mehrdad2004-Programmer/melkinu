<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SailingCases;
use App\Models\SailingCasesRequest;
use App\Models\SailingCasesRequests;
use App\Models\SailingCasesWorkFlow;
use Illuminate\Support\Facades\DB;
require_once __DIR__ . "../../../jdf/jdf.php";
class SailingController extends Controller
{
    // -------- SailingCases --------

    public function indexCases()
    {
        try {
            //show cases in main page
            $cases = SailingCases::orderBy("id", "desc")->get();
            if($cases->isEmpty()){
                return response()->json([
                    "msg" => "not found",
                    "statuscode" => 404
                ], 404);
            }
            return response()->json($cases, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'خطا در دریافت پرونده‌ها'], 500);
        }
    }

    public function showCase()
    {
        try {
            //show cases in kartable
            $case = SailingCasesRequests::with([
                "work_flow",
                "cases"
            ])->get();
            if($case->isEmpty()){
                return response()->json([
                    "msg" => "not found",
                    "statuscode" => 404
                ], 404);
            }
            return response()->json($case, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'پرونده یافت نشد'], 500);
        }
    }

    public function storeCase(Request $request)
    {
        try {
            $tr_code = SailingCases::orderBy("id", "desc")->first() ? SailingCases::orderBy("id", 'desc')->first()->id + 1 : 1;
            $all = $request->all();
            $all['date'] = jdate("Y/m/d");
            $all['time'] = jdate("H:i:s");

            $case = SailingCases::create($all);

            return response()->json([
                "msg" => "inserted",
                "statuscode" => 200
            ], 200);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage() . " at line " . $e->getLine()], 500);
        }
    }

    public function updateCase(Request $request, $id)
    {
        try {
            $case = SailingCases::findOrFail($id);
            $case->update($request->all());
            return response()->json($case, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'خطا در بروزرسانی پرونده'], 500);
        }
    }

    public function destroyCase($id)
    {
        try {
            $case = SailingCases::findOrFail($id);
            $case->delete();
            return response()->json(['message' => 'پرونده حذف شد'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'خطا در حذف پرونده'], 500);
        }
    }

    // -------- SailingCasesRequest --------

    public function storeRequest(Request $request)
    {
        try {
            $all = $request->all();
            $all['date'] = jdate("Y/m/d");
            $all['time'] = jdate("H:i:s");
            DB::beginTransaction();
            SailingCasesRequests::create($all);
            SailingCasesWorkFlow::create($all);
            DB::commit();
            return response()->json([
                "msg" => "inserted",
                "statuscode" => 201
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage() . " at line " . $e->getLine(), "statuscode" => 500], 500);
        }
    }

    public function updateRequest(Request $request, $id)
    {
        try {
            $req = SailingCasesWorkFlow::where("tr_code", $request->tr_code);
            $req->update($request->all());
            return response()->json([
                "data" => "updated",
                "statuscode" => 200
            ], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'خطا در بروزرسانی درخواست'], 500);
        }
    }

    public function destroyRequest(Request $request)
    {
        try {
            DB::beginTransaction();
            SailingCasesRequests::where("id", $request->tr_code)->delete();
            SailingCasesWorkFlow::where("tr_code", $request->tr_code)->delete();
            DB::commit();
            return response()->json(['message' => 'درخواست حذف شد'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'خطا در حذف درخواست'], 500);
        }
    }

    // -------- SailingCasesWorkFlow --------

    // public function storeWorkFlow(Request $request)
    // {
    //     try {
    //         $workflow = SailingCasesWorkFlow::create($request->all());
    //         return response()->json($workflow, 201);
    //     } catch (\Exception $e) {
    //         return response()->json(['error' => 'خطا در ثبت جریان کاری'], 500);
    //     }
    // }

    public function updateWorkFlow(Request $request)
    {
        try {
            $wf = SailingCasesWorkFlow::where("tr_code", $request->tr_code);
            $wf->update($request->all());
            return response()->json($wf, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'خطا در بروزرسانی جریان کاری'], 500);
        }
    }

    // public function destroyWorkFlow($id)
    // {
    //     try {
    //         $wf = SailingCasesWorkFlow::findOrFail($id);
    //         $wf->delete();
    //         return response()->json(['message' => 'جریان کاری حذف شد'], 200);
    //     } catch (\Exception $e) {
    //         return response()->json(['error' => 'خطا در حذف جریان کاری'], 500);
    //     }
    // }
}
