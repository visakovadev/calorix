<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserInfo;
use Illuminate\Http\Request;

class UserInfoController extends Controller
{
    public function show(Request $request)
    {
        $userInfo = $request->user()->info;

        return view('user_info.show', [
            'userInfo' => $userInfo
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'age' => 'required|integer|min:1|max:120',
            'height' => 'required|numeric|min:50|max:300',
            'weight' => 'required|numeric|min:20|max:500',
            'gender' => 'required|in:male,female',
            'activity_level' => 'required|in:sedentary,light,moderate,active,very_active',
            'weight_goal' => 'required|in:maintain,lose,gain',
            'target_weight' => 'nullable|numeric|min:20|max:500',
        ]);

        $user = $request->user();

        if ($user->info) {
            $user->info->update($validated);
        } else {
            $user->info()->create($validated);
        }

        return redirect()->back()->with('success', 'Информация обновлена успешно!');
    }

    public function destroy(Request $request)
    {
        $user = $request->user();
        if ($user && $user->info) {
            $user->info->delete();
        }
        return redirect()->back()->with('success', 'Информация удалена успешно!');
    }

    public function apiStore(Request $request)
    {
        $validated = $request->validate([
            'age' => 'required|integer|min:1|max:120',
            'height' => 'required|numeric|min:50|max:300',
            'weight' => 'required|numeric|min:20|max:500',
            'gender' => 'required|in:male,female',
            'activity_level' => 'required|in:sedentary,light,moderate,active,very_active',
            'weight_goal' => 'required|in:maintain,lose,gain',
            'target_weight' => 'nullable|numeric|min:20|max:500',
        ]);

        $user = $request->user();

        if ($user->info) {
            $user->info->update($validated);
        } else {
            $user->info()->create($validated);
        }

        return response()->json([
            'message' => 'Информация обновлена успешно!',
            'user_info' => $user->fresh()->info,
            'calculated_norms' => [
                'bmi' => $user->info->bmi,
                'bmr' => $user->info->bmr,
                'daily_calories' => $user->info->daily_calories_norm,
                'daily_protein' => $user->info->daily_protein_norm,
                'daily_fat' => $user->info->daily_fat_norm,
                'daily_carbs' => $user->info->daily_carbs_norm,
            ]
        ]);
    }

    public function apiDestroy(Request $request)
    {
        $user = $request->user();
        if ($user->info) {
            $user->info->delete();
            return response()->json(['message' => 'Информация удалена успешно!']);
        }

        return response()->json(['message' => 'Информация не найдена'], 404);
    }
}
