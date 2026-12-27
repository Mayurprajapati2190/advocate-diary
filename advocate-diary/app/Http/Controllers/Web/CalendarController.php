<?php

namespace App\Http\Controllers\Web;

use App\Models\DiaryEntry;
use App\Models\Hearing;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CalendarController extends WebDiaryController
{
    public function __invoke(Request $request): Response
    {
        $month = $request->string('month')->toString() ?: now()->format('Y-m');
        $teamId = $this->teamId($request);

        return Inertia::render('diary/Calendar', [
            'month' => $month,
            'hearings' => Hearing::query()
                ->with('case.client')
                ->where('team_id', $teamId)
                ->where('hearing_date', 'like', $month.'%')
                ->orderBy('hearing_date')
                ->get(),
            'diary' => DiaryEntry::query()
                ->with('case')
                ->where('team_id', $teamId)
                ->where('entry_date', 'like', $month.'%')
                ->orderBy('entry_date')
                ->get(),
        ]);
    }
}
