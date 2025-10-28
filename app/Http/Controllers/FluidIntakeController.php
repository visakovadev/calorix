<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFluidIntakeRequest;
use App\Models\FluidIntake;
use Illuminate\Http\Request;

class FluidIntakeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $today = now()->toDateString();
        $intakes = $user->fluidIntakes()
            ->whereDate('logged_at', $today)
            ->orderByDesc('logged_at')
            ->get();

        $totalMl = $intakes->sum('amount_ml');
        $totalsByType = $intakes->groupBy('type')->map(fn($g) => $g->sum('amount_ml'));

        return view('drink.index', [
            'intakes' => $intakes,
            'totalMl' => $totalMl,
            'totalsByType' => $totalsByType,
            'today' => $today,
        ]);
    }

    public function store(StoreFluidIntakeRequest $request)
    {
        $data = $request->validated();
        if (empty($data['logged_at'])) {
            $data['logged_at'] = now();
        }

        $request->user()->fluidIntakes()->create($data);
        return redirect()->route('drink.index')->with('status', 'Запись добавлена');
    }

    public function destroy(Request $request, FluidIntake $fluidIntake)
    {
        abort_unless($fluidIntake->user_id === $request->user()->id, 403);
        $fluidIntake->delete();

        return redirect()->route('drink.index')->with('status', 'Запись удалена');
    }
}
