<?php

namespace App\Http\Controllers\Api;

use App\Models\CaseFile;
use App\Models\Client;
use App\Models\Fee;
use App\Models\Hearing;
use App\Models\Reminder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends ApiController
{
    public function __invoke(Request $request): JsonResponse
    {
        $teamId = $this->teamId($request);
        $today = now()->toDateString();

        $todayHearings = Hearing::query()
            ->with('case.client')
            ->where('team_id', $teamId)
            ->whereDate('hearing_date', $today)
            ->orderBy('hearing_date')
            ->get();

        $upcoming = Hearing::query()
            ->with('case.client')
            ->where('team_id', $teamId)
            ->whereDate('hearing_date', '>', $today)
            ->orderBy('hearing_date')
            ->limit(10)
            ->get();

        return response()->json([
            'today' => $today,
            'today_hearings' => $todayHearings,
            'upcoming_hearings' => $upcoming,
            'open_cases' => CaseFile::query()->where('team_id', $teamId)->where('status', 'open')->count(),
            'clients' => Client::query()->where('team_id', $teamId)->count(),
            'pending_reminders' => Reminder::query()->where('team_id', $teamId)->where('done', false)->count(),
            'due_reminders' => Reminder::query()
                ->with('case')
                ->where('team_id', $teamId)
                ->where('done', false)
                ->where('remind_at', '<=', now()->endOfDay())
                ->orderBy('remind_at')
                ->get(),
            'unpaid_fees' => (float) Fee::query()->where('team_id', $teamId)->where('status', 'unpaid')->sum('amount'),
        ]);
    }
}
