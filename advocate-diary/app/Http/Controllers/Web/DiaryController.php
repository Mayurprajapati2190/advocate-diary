<?php

namespace App\Http\Controllers\Web;

use App\Models\CaseFile;
use App\Models\DiaryEntry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DiaryController extends WebDiaryController
{
    public function index(Request $request): Response
    {
        $teamId = $this->teamId($request);
        $query = DiaryEntry::query()
            ->with('case')
            ->where('team_id', $teamId)
            ->latest('entry_date');

        if ($request->filled('date')) {
            $query->whereDate('entry_date', $request->string('date')->toString());
        }

        return Inertia::render('diary/Diary', [
            'entries' => $query->get(),
            'cases' => CaseFile::query()->where('team_id', $teamId)->orderBy('title')->get(['id', 'title', 'case_number']),
            'filters' => ['date' => $request->string('date')->toString()],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['team_id'] = $this->teamId($request);
        DiaryEntry::query()->create($data);

        return back()->with('success', 'Diary entry saved.');
    }

    public function update(Request $request, string $current_team, DiaryEntry $diary): RedirectResponse
    {
        $this->authorizeTeam($diary->team_id, $request);
        $diary->update($this->validated($request));

        return back()->with('success', 'Diary entry updated.');
    }

    public function destroy(Request $request, string $current_team, DiaryEntry $diary): RedirectResponse
    {
        $this->authorizeTeam($diary->team_id, $request);
        $diary->delete();

        return back()->with('success', 'Diary entry deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'case_id' => $this->teamCaseRule($request),
            'entry_date' => ['required', 'date'],
            'title' => ['required', 'string', 'max:255'],
            'body' => ['nullable', 'string'],
        ]);
    }
}
