<?php

namespace App\Http\Controllers\Web;

use App\Models\CaseFile;
use App\Models\Hearing;
use App\Support\HearingReminderSync;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class HearingController extends WebDiaryController
{
    public function index(Request $request): Response
    {
        $teamId = $this->teamId($request);

        return Inertia::render('diary/Hearings', [
            'hearings' => Hearing::query()
                ->with('case.client')
                ->where('team_id', $teamId)
                ->orderByDesc('hearing_date')
                ->get(),
            'cases' => CaseFile::query()->where('team_id', $teamId)->orderBy('title')->get(['id', 'title', 'case_number']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $case = CaseFile::query()->findOrFail($data['case_id']);
        $this->authorizeTeam($case->team_id, $request);

        $data['team_id'] = $case->team_id;
        $hearing = Hearing::query()->create($data);
        $this->syncCaseDate($case, $hearing);
        app(HearingReminderSync::class)->syncHearing($hearing->fresh('case'));

        return back()->with('success', 'Hearing saved.');
    }

    public function update(Request $request, string $current_team, Hearing $hearing): RedirectResponse
    {
        $this->authorizeTeam($hearing->team_id, $request);
        $hearing->update($this->validated($request, false));
        $this->syncCaseDate($hearing->case, $hearing);
        app(HearingReminderSync::class)->syncHearing($hearing->fresh('case'));

        return back()->with('success', 'Hearing updated.');
    }

    public function destroy(Request $request, string $current_team, Hearing $hearing): RedirectResponse
    {
        $this->authorizeTeam($hearing->team_id, $request);
        $hearing->delete();

        return back()->with('success', 'Hearing deleted.');
    }

    private function validated(Request $request, bool $creating = true): array
    {
        return $request->validate([
            'case_id' => $creating ? $this->teamCaseRule($request, true) : ['sometimes', ...$this->teamCaseRule($request, true)],
            'hearing_date' => [$creating ? 'required' : 'sometimes', 'date'],
            'court' => ['nullable', 'string', 'max:255'],
            'purpose' => ['nullable', 'string', 'max:255'],
            'result' => ['nullable', 'string', 'max:255'],
            'next_date' => ['nullable', 'date'],
        ]);
    }

    private function syncCaseDate(CaseFile $case, Hearing $hearing): void
    {
        $next = $hearing->next_date ?: $hearing->hearing_date;
        $case->update(['next_date' => $next]);
    }
}
