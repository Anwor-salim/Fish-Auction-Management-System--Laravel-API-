<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFishPostRequest;
use App\Http\Requests\UpdateFishPostRequest;
use App\Models\FishPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FishPostController extends Controller
{
    // ================================
    // عرض كل إعلانات المستخدم
    // ================================
    public function index()
    {
        try {

            $posts = FishPost::where('user_id', Auth::id())->get();

            return response()->json([
                "success" => true,
                "data" => $posts
            ]);

        } catch (\Exception $e) {

            return response()->json([
                "success" => false,
                "message" => "Failed to retrieve posts",
                "error" => $e->getMessage()
            ], 500);
        }
    }

    // ================================
    // إنشاء إعلان جديد
    // ================================
    public function store(StoreFishPostRequest $request)
    {
        try {

            $data = $request->validated();
            $data['user_id'] = Auth::id();
            $data['status'] = 'available';

            $post = FishPost::create($data);

            return response()->json([
                "success" => true,
                "message" => "Fish post created successfully",
                "data" => $post
            ], 201);

        } catch (\Exception $e) {

            return response()->json([
                "success" => false,
                "message" => "Could not create fish post",
                "error" => $e->getMessage()
            ], 500);
        }
    }

    // ================================
    // عرض إعلان محدد
    // ================================
    public function show($id)
    {
        try {

            $post = FishPost::find($id);

            if (!$post) {
                return response()->json([
                    "success" => false,
                    "message" => "Fish post not found"
                ], 404);
            }

            return response()->json([
                "success" => true,
                "data" => $post
            ]);

        } catch (\Exception $e) {

            return response()->json([
                "success" => false,
                "message" => "Something went wrong",
                "error" => $e->getMessage()
            ], 500);
        }
    }

    // ================================
    // تعديل إعلان
    // ================================
    public function update(UpdateFishPostRequest $request, $id)
    {
        try {

            $post = FishPost::find($id);

            if (!$post) {
                return response()->json([
                    "success" => false,
                    "message" => "Fish post not found"
                ], 404);
            }

            if ($post->user_id !== Auth::id()) {
                return response()->json([
                    "success" => false,
                    "message" => "Unauthorized"
                ], 403);
            }

            $post->update($request->validated());

            return response()->json([
                "success" => true,
                "message" => "Fish post updated successfully",
                "data" => $post
            ]);

        } catch (\Exception $e) {

            return response()->json([
                "success" => false,
                "message" => "Could not update fish post",
                "error" => $e->getMessage()
            ], 500);
        }
    }

    // ================================
    // حذف إعلان
    // ================================
    public function destroy($id)
    {
        try {

            $post = FishPost::find($id);

            if (!$post) {
                return response()->json([
                    "success" => false,
                    "message" => "Fish post not found"
                ], 404);
            }

            if ($post->user_id !== Auth::id()) {
                return response()->json([
                    "success" => false,
                    "message" => "Unauthorized"
                ], 403);
            }

            $post->delete();

            return response()->json([
                "success" => true,
                "message" => "Fish post deleted successfully"
            ]);

        } catch (\Exception $e) {

            return response()->json([
                "success" => false,
                "message" => "Could not delete fish post",
                "error" => $e->getMessage()
            ], 500);
        }
    }

    // ================================
    // عرض الإعلانات المتاحة للجميع
    // ================================
    public function available()
    {
        try {

            $posts = FishPost::where('status', 'available')->get();

            return response()->json([
                "success" => true,
                "data" => $posts
            ]);

        } catch (\Exception $e) {

            return response()->json([
                "success" => false,
                "message" => "Failed to load available posts",
                "error" => $e->getMessage()
            ], 500);
        }
    }
}
