<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profile;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function show($id)
{
    $profile = Profile::where('user_id', $id)->first();

    if (!$profile) {
        return response()->json(['message' => 'Profile not found'], 404);
    }

    return response()->json($profile);
}
    // عرض الملف الشخصي للمستخدم الحالي
    public function index()
    {
        $profile = Auth::user()->profile;
        return response()->json($profile);
    }

    // إنشاء الملف الشخصي
    public function store(Request $request)
    {
        $request->validate([
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'user_type' => 'required|in:buyer,fisherman',
        ]);

        $profile = Profile::create([
            'user_id' => Auth::id(),
            'phone' => $request->phone,
            'address' => $request->address,
            'user_type' => $request->user_type,
        ]);

        return response()->json($profile, 201);
    }

    // تحديث الملف الشخصي
    public function update(Request $request, $id)
{
    $profile = Profile::find($id);

    if (!$profile) {
        return response()->json(['message' => 'Profile not found'], 404);
    }

    $profile->update($request->only(['avatar', 'city', 'location', 'bio']));

    return response()->json($profile);
}


    // حذف الملف الشخصي (اختياري)
    public function destroy($id)
    {
        $profile = Profile::findOrFail($id);

        if ($profile->user_id != Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $profile->delete();
        return response()->json(['message' => 'Profile deleted']);
    }
}
