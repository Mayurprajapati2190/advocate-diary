<?php

namespace App\Http\Controllers;

use App\Models\CaseFile;
use App\Models\Client;
use App\Models\Fee;
use App\Models\Hearing;
use App\Models\Reminder;
use App\Models\TeamInvitation;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $email = strtolower($request->user()->email);
        $teamId = $request->user()->current_team_id ?: $request->user()->personalTeam()?->id;
        $today = now()->toDateString();

        $pendingInvitations = TeamInvitation::query()
            ->with(['inviter', 'team'])
            ->whereRaw('LOWER(email) = ?', [$email])
            ->whereNull('accepted_at')
            ->where(fn ($query) => $query
                ->whereNull('expires_at')
                ->orWhere('expires_at', '>=', now()))
            ->latest()
            ->get()
            ->map(fn (TeamInvitation $invitation) => [
                'code' => $invitation->code,
                'inviterName' => $invitation->inviter->name,
                'team' => [
                    'name' => $invitation->team->name,
                    'slug' => $invitation->team->slug,
                ],
            ]);

        $stats = [
            'open_cases' => 0,
            'clients' => 0,
            'pending_reminders' => 0,
            'unpaid_fees' => 0,
        ];
        $todayHearings = [];
        $upcomingHearings = [];
        $dueReminders = [];

        if ($teamId) {
            $todayHearings = Hearing::query()
                ->with('case.client')
                ->where('team_id', $teamId)
                ->whereDate('hearing_date', $today)
                ->orderBy('hearing_date')
                ->get();

            $upcomingHearings = Hearing::query()
                ->with('case.client')
                ->where('team_id', $teamId)
                ->whereDate('hearing_date', '>', $today)
                ->orderBy('hearing_date')
                ->limit(8)
                ->get();

            $dueReminders = Reminder::query()
                ->with('case')
                ->where('team_id', $teamId)
                ->where('done', false)
                ->where('remind_at', '<=', now()->endOfDay())
                ->orderBy('remind_at')
                ->get();

            $stats = [
                'open_cases' => CaseFile::query()->where('team_id', $teamId)->where('status', 'open')->count(),
                'clients' => Client::query()->where('team_id', $teamId)->count(),
                'pending_reminders' => Reminder::query()->where('team_id', $teamId)->where('done', false)->count(),
                'unpaid_fees' => (float) Fee::query()->where('team_id', $teamId)->where('status', 'unpaid')->sum('amount'),
            ];
        }

        return Inertia::render('Dashboard', [
            'pendingInvitations' => $pendingInvitations,
            'isAdmin' => (bool) $request->user()->is_admin,
            'stats' => $stats,
            'todayHearings' => $todayHearings,
            'upcomingHearings' => $upcomingHearings,
            'dueReminders' => $dueReminders,
        ]);
    }
}
