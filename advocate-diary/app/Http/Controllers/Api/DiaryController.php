<?php

namespace App\Http\Controllers\Api;

use App\Models\DiaryEntry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DiaryController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = DiaryEntry::query()
            ->with('case')
            ->where('team_id', $this->teamId($request))
            ->latest('entry_date');

        if ($request->filled('date')) {
            $query->whereDate('entry_date', $request->string('date')->toString());
        }

        return response()->json($query->get());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validated($request);
        $data['team_id'] = $this->teamId($request);

        return response()->json(DiaryEntry::query()->create($data)->load('case'), 201);
    }

    public function update(Request $request, DiaryEntry $diary): JsonResponse
    {
        abort_unless($diary->team_id === $this->teamId($request), 404);
        $diary->update($this->validated($request));

        return response()->json($diary->fresh()->load('case'));
    }

    public function destroy(Request $request, DiaryEntry $diary): JsonResponse
    {
        abort_unless($diary->team_id === $this->teamId($request), 404);
        $diary->delete();

        return response()->json(['message' => 'Deleted']);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'case_id' => ['nullable', 'integer', 'exists:cases,id'],
            'entry_date' => ['required', 'date'],
            'title' => ['required', 'string', 'max:255'],
            'body' => ['nullable', 'string'],
        ]);
    }
}
