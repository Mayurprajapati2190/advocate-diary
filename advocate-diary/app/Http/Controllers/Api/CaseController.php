<?php

namespace App\Http\Controllers\Api;

use App\Models\CaseFile;
use App\Support\HearingReminderSync;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CaseController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = CaseFile::query()
            ->with('client')
            ->where('team_id', $this->teamId($request))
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

        if ($court = $request->string('court')->toString()) {
            $query->where('court', 'like', "%{$court}%");
        }

        if ($request->filled('client_id')) {
            $query->where('client_id', $request->integer('client_id'));
        }

        return response()->json($query->get());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validated($request);
        $data['team_id'] = $this->teamId($request);

        $case = CaseFile::query()->create($data);
        app(HearingReminderSync::class)->syncCaseNextDate($case);

        return response()->json($case->load('client'), 201);
    }

    public function show(Request $request, CaseFile $case): JsonResponse
    {
        abort_unless($case->team_id === $this->teamId($request), 404);

        return response()->json($case->load('client'));
    }

    public function update(Request $request, CaseFile $case): JsonResponse
    {
        abort_unless($case->team_id === $this->teamId($request), 404);
        $case->update($this->validated($request));
        app(HearingReminderSync::class)->syncCaseNextDate($case->fresh());

        return response()->json($case->fresh()->load('client'));
    }

    public function destroy(Request $request, CaseFile $case): JsonResponse
    {
        abort_unless($case->team_id === $this->teamId($request), 404);
        $case->delete();

        return response()->json(['message' => 'Deleted']);
    }

    public function hearings(Request $request, CaseFile $case): JsonResponse
    {
        abort_unless($case->team_id === $this->teamId($request), 404);

        return response()->json($case->hearings()->latest('hearing_date')->get());
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'client_id' => ['nullable', 'integer', 'exists:clients,id'],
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
