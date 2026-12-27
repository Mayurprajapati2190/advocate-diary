<?php

namespace App\Http\Controllers\Web;

use App\Models\CaseFile;
use App\Models\Fee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class FeeController extends WebDiaryController
{
    public function index(Request $request): Response
    {
        $teamId = $this->teamId($request);

        return Inertia::render('diary/Fees', [
            'fees' => Fee::query()
                ->with('case')
                ->where('team_id', $teamId)
                ->latest('fee_date')
                ->get(),
            'cases' => CaseFile::query()->where('team_id', $teamId)->orderBy('title')->get(['id', 'title', 'case_number']),
            'unpaidTotal' => (float) Fee::query()->where('team_id', $teamId)->where('status', 'unpaid')->sum('amount'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['team_id'] = $this->teamId($request);
        Fee::query()->create($data);

        return back()->with('success', 'Fee saved.');
    }

    public function update(Request $request, string $current_team, Fee $fee): RedirectResponse
    {
        $this->authorizeTeam($fee->team_id, $request);
        $fee->update($this->validated($request));

        return back()->with('success', 'Fee updated.');
    }

    public function destroy(Request $request, string $current_team, Fee $fee): RedirectResponse
    {
        $this->authorizeTeam($fee->team_id, $request);
        $fee->delete();

        return back()->with('success', 'Fee deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'case_id' => $this->teamCaseRule($request, true),
            'amount' => ['required', 'numeric', 'min:0'],
            'type' => ['nullable', 'string', 'max:50'],
            'status' => ['nullable', 'string', 'max:50'],
            'fee_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);
    }
}
