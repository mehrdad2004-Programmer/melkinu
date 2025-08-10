<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TicketStatus;
use App\Models\TicketWorkflow;

require_once __DIR__ . "/../../jdf/jdf.php";


class TicketController extends Controller
{
    public function store(Request $request)
    {
        $date = jdate("Y/m/d");
        $time = jdate("H:i:s");
        
        $request->validate([
            'sender' => 'required|string',
            'receptor' => 'nullable|string',
            'title' => 'required|string',
            'content' => 'required|string',
            'status' => 'nullable|string',
        ]);

        // تولید tr_code بین 1000 تا 9999 به صورت یکتا
        $lastCode = TicketStatus::max('tr_code');
        $tr_code = $lastCode ? $lastCode + 1 : 1000;

        // if ($tr_code > 9999) {
        //     return response()->json(['error' => 'حداکثر تعداد تیکت‌ها ثبت شده است.'], 400);
        // }

        // ذخیره فایل در صورت وجود
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')
                ->storeAs("private/tickets", $tr_code . '.' . $request->file('attachment')->getClientOriginalExtension());

            if ($attachmentPath) {
                // ذخیره وضعیت
                TicketStatus::create([
                    'tr_code' => $tr_code,
                    'status' => 1
                ]);

                // ثبت پیام در workflow
                TicketWorkflow::create(array(
                    'tr_code' => $tr_code,
                    'sender' => $request->sender,
                    'receptor' => $request->receptor,
                    'date' => $date,
                    'time' => $time,
                    'title' => $request->title,
                    'content' => $request->content,
                    'attachment' => $request->attachment,
                    'station' => $request->status,
                ));

                return response()->json([
                    'message' => 'تیکت با موفقیت ثبت شد',
                    'tr_code' => $tr_code,
                    "statuscode" => 201
                ], 201);
            }

            return response()->json([
                "msg" => "not uploaded",
                "statuscode" => 400
            ], 400);
        }

        // ذخیره وضعیت
        TicketStatus::create([
            'tr_code' => $tr_code,
            'status' => 1
        ]);

        // ثبت پیام در workflow
        TicketWorkflow::create([
            'tr_code' => $tr_code,
            'sender' => $request->sender,
            'receptor' => $request->receptor,
            'date' => $date,
            'time' => $time,
            'title' => $request->title,
            'content' => $request->content,
            'attachment' => $request->attachment,
            'station' => $request->status,
        ]);

        return response()->json([
            'message' => 'تیکت با موفقیت ثبت شد',
            'tr_code' => $tr_code,
            "statuscode" => 201
        ], 201);
    }


    public function fetch(){
        $info = TicketStatus::with(["workflows"])->orderBy("id", "desc")->get();

        if($info-> isEmpty()){
            return response()->json([
                "statuscode" => 404
            ], 404);
        }

        return response()-> json([
            "data"=> $info,
            "statuscode"=> 200
        ], 200);

    }

    public function updateStatus(Request $request){
        $updated = TicketStatus::where("tr_code", $request->tr_code)->update($request->all());

        if(!$updated){
           return response()->json([
               "msg" => "could not be updated",
               "statuscode" => "400"
           ], 400);
        }

        return response()->json([
            "msg" => "updated",
            "statuscode" => 200
        ], 200);
    }
}
