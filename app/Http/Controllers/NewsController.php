<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
require_once __DIR__ . "../../../jdf/jdf.php";
class NewsController extends Controller
{
    public function index()
    {
        try {
            $news = News::all();
            return response()->json($news, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'خطا در دریافت اخبار'], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $all = $request->all();
            $all['date'] = jdate("Y/m/d");
            $all['time'] = jdate("H:i:s");
            $news = News::create($all);
            return response()->json($news, 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage() . " at line " . $e->getLine(), "statuscode" => 500], 500);
        }
    }

    public function show($id)
    {
        try {
            $news = News::findOrFail($id);
            return response()->json($news, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'خبر یافت نشد'], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $news = News::findOrFail($id);
            $news->update($request->all());
            return response()->json($news, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'خطا در بروزرسانی خبر'], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $news = News::findOrFail($id);
            $news->delete();
            return response()->json(['message' => 'خبر حذف شد'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'خطا در حذف خبر'], 500);
        }
    }
}
