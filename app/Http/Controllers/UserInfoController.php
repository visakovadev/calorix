<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserInfo;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserInfoController extends Controller
{
    public function show(Request $request)
    {
        $userInfo = $request->user()->info;
        
        return Inertia::render('UserInfo/Show', [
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
        ]);

       
       $user = $request->user();
        
        if ($user->info) {
            $user->info->update($validated);
        } else {
            $user->info()->create($validated);
        }

        return redirect()->back()->with('success', 'Информация обновлена успешно!');
    }

public function destroy()
{
    $user = auth()->user();
    if ($user->info) {
        $user->info->delete();
    }
    return redirect()->back()->with('success', 'Информация удалена успешно!');
}

}
