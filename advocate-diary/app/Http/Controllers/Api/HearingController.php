<?php

namespace App\Http\Controllers\Api;

use App\Models\CaseFile;
use App\Models\Hearing;
use App\Support\HearingReminderSync;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HearingController extends ApiController
{
    public function store(Request $request): JsonResponse
    {
        $data = $this->validated($request);
        $case = CaseFile::query()->findOrFail($data['case_id']);
        abort_unless($case->team_id === $this->teamId($request), 404);

        $data['team_id'] = $case->team_id;
        $hearing = Hearing::query()->create($data);
        $this->syncCaseDate($case, $hearing);
        app(HearingReminderSync::class)->syncHearing($hearing->fresh('case'));

        return response()->json($hearing->load('case.client'), 201);
    }

    public function update(Request $request, Hearing $hearing): JsonResponse
    {
        abort_unless($hearing->team_id === $this->teamId($request), 404);
        $hearing->update($this->validated($request, false));
        $this->syncCaseDate($hearing->case, $hearing);
        app(HearingReminderSync::class)->syncHearing($hearing->fresh('case'));

        return response()->json($hearing->fresh()->load('case.client'));
    }

    public function destroy(Request $request, Hearing $hearing): JsonResponse
    {
        abort_unless($hearing->team_id === $this->teamId($request), 404);
        $hearing->delete();

        return response()->json(['message' => 'Deleted']);
    }

    private function validated(Request $request, bool $creating = true): array
    {
        return $request->validate([
            'case_id' => [$creating ? 'required' : 'sometimes', 'integer', 'exists:cases,id'],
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
