<?php

namespace App\Http\Controllers\Web;

use App\Models\CaseFile;
use App\Models\Reminder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ReminderController extends WebDiaryController
{
    public function index(Request $request): Response
    {
        $teamId = $this->teamId($request);

        $reminders = Reminder::query()
            ->with('case')
            ->where('team_id', $teamId)
            ->orderBy('remind_at')
            ->get();

        return Inertia::render('diary/Reminders', [
            'reminders' => $reminders,
            'groups' => [
                'overdue' => $reminders->where('status', 'overdue')->values(),
                'today' => $reminders->where('status', 'today')->values(),
                'upcoming' => $reminders->where('status', 'upcoming')->values(),
                'done' => $reminders->where('status', 'done')->values(),
            ],
            'cases' => CaseFile::query()->where('team_id', $teamId)->orderBy('title')->get(['id', 'title', 'case_number']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['team_id'] = $this->teamId($request);
        Reminder::query()->create($data);

        return back()->with('success', 'Reminder saved.');
    }

    public function update(Request $request, string $current_team, Reminder $reminder): RedirectResponse
    {
        $this->authorizeTeam($reminder->team_id, $request);
        $reminder->update($this->validated($request, false));

        return back()->with('success', 'Reminder updated.');
    }

    public function destroy(Request $request, string $current_team, Reminder $reminder): RedirectResponse
    {
        $this->authorizeTeam($reminder->team_id, $request);
        $reminder->delete();

        return back()->with('success', 'Reminder deleted.');
    }

    private function validated(Request $request, bool $creating = true): array
    {
        return $request->validate([
            'case_id' => $this->teamCaseRule($request),
            'hearing_id' => ['nullable', 'integer', Rule::exists('hearings', 'id')->where('team_id', $this->teamId($request))],
            'title' => [$creating ? 'required' : 'sometimes', 'string', 'max:255'],
            'remind_at' => [$creating ? 'required' : 'sometimes', 'date'],
            'done' => ['nullable', 'boolean'],
        ]);
    }
}
