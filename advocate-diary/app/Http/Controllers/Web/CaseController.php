<?php

namespace App\Http\Controllers\Web;

use App\Models\CaseFile;
use App\Models\Client;
use App\Support\HearingReminderSync;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CaseController extends WebDiaryController
{
    public function index(Request $request): Response
    {
        $teamId = $this->teamId($request);
        $query = CaseFile::query()
            ->with('client')
            ->where('team_id', $teamId)
            ->latest();

        if ($search = $request->string('q')->toString()) {
            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', "%{$search}%")
                    ->orWhere('case_number', 'like', "%{$search}%")
                    ->orWhere('opposite_party', 'like', "%{$search}%");
            });
        }

        if ($status = $request->string('status')->toString()) {
            $query->where('status', $status);
        }

        return Inertia::render('diary/Cases', [
            'cases' => $query->get(),
            'clients' => Client::query()->where('team_id', $teamId)->orderBy('name')->get(['id', 'name']),
            'filters' => [
                'q' => $request->string('q')->toString(),
                'status' => $request->string('status')->toString(),
            ],
        ]);
    }

    public function show(Request $request, string $current_team, CaseFile $case): Response
    {
        $this->authorizeTeam($case->team_id, $request);

        return Inertia::render('diary/CaseShow', [
            'caseFile' => $case->load([
                'client',
                'hearings' => fn ($query) => $query->latest('hearing_date'),
                'fees' => fn ($query) => $query->latest('fee_date'),
                'documents' => fn ($query) => $query->latest(),
                'diaryEntries' => fn ($query) => $query->latest('entry_date'),
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['team_id'] = $this->teamId($request);
        $case = CaseFile::query()->create($data);
        app(HearingReminderSync::class)->syncCaseNextDate($case);

        return redirect()->route('cases.show', $case)->with('success', 'Case saved.');
    }

    public function update(Request $request, string $current_team, CaseFile $case): RedirectResponse
    {
        $this->authorizeTeam($case->team_id, $request);
        $case->update($this->validated($request));
        app(HearingReminderSync::class)->syncCaseNextDate($case->fresh());

        return back()->with('success', 'Case updated.');
    }

    public function destroy(Request $request, string $current_team, CaseFile $case): RedirectResponse
    {
        $this->authorizeTeam($case->team_id, $request);
        $case->delete();

        return redirect()->route('cases.index')->with('success', 'Case deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'client_id' => ['nullable', 'integer', \Illuminate\Validation\Rule::exists('clients', 'id')->where('team_id', $this->teamId($request))],
            'case_number' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'court' => ['nullable', 'string', 'max:255'],
            'case_type' => ['nullable', 'string', 'max:255'],
            'filing_date' => ['nullable', 'date'],
            'status' => ['nullable', 'string', 'max:50'],
            'stage' => ['nullable', 'string', 'max:255'],
            'opposite_party' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'next_date' => ['nullable', 'date'],
        ]);
    }
}
