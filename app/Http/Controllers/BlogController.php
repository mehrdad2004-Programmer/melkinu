<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
require_once __DIR__ . "../../../jdf/jdf.php";
class BlogController extends Controller
{
    public function index()
    {
        try {
            $blogs = Blog::all();
            return response()->json($blogs, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'خطا در دریافت اطلاعات'], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $all = $request->all();
            $all['date'] = jdate("Y/m/d");
            $all['time'] = jdate("H:i:s");
            $blog = Blog::create($all);
            return response()->json($blog, 201);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage() . " at line " . $e->getLine(), "statuscode" => 500], 500);
        }
    }

    public function show($id)
    {
        try {
            $blog = Blog::findOrFail($id);
            return response()->json($blog, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'پیدا نشد'], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $blog = Blog::findOrFail($id);
            $blog->update($request->all());
            return response()->json($blog, 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'خطا در بروزرسانی'], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $blog = Blog::findOrFail($id);
            $blog->delete();
            return response()->json(['message' => 'حذف شد'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'خطا در حذف'], 500);
        }
    }
}
