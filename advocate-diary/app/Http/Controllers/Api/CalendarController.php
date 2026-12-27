<?php

namespace App\Http\Controllers\Api;

use App\Models\DiaryEntry;
use App\Models\Hearing;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CalendarController extends ApiController
{
    public function __invoke(Request $request): JsonResponse
    {
        $month = $request->string('month')->toString() ?: now()->format('Y-m');
        $teamId = $this->teamId($request);

        return response()->json([
            'month' => $month,
            'hearings' => Hearing::query()
                ->with('case.client')
                ->where('team_id', $teamId)
                ->where('hearing_date', 'like', $month.'%')
                ->orderBy('hearing_date')
                ->get(),
            'diary' => DiaryEntry::query()
                ->where('team_id', $teamId)
                ->where('entry_date', 'like', $month.'%')
                ->orderBy('entry_date')
                ->get(),
        ]);
    }
}
