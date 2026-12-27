<?php

namespace App\Http\Controllers\Api;

use App\Models\Reminder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReminderController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        return response()->json(
            Reminder::query()
                ->with('case')
                ->where('team_id', $this->teamId($request))
                ->orderBy('remind_at')
                ->get()
        );
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validated($request);
        $data['team_id'] = $this->teamId($request);

        return response()->json(Reminder::query()->create($data)->load('case'), 201);
    }

    public function update(Request $request, Reminder $reminder): JsonResponse
    {
        abort_unless($reminder->team_id === $this->teamId($request), 404);
        $reminder->update($this->validated($request, false));

        return response()->json($reminder->fresh()->load('case'));
    }

    public function destroy(Request $request, Reminder $reminder): JsonResponse
    {
        abort_unless($reminder->team_id === $this->teamId($request), 404);
        $reminder->delete();

        return response()->json(['message' => 'Deleted']);
    }

    private function validated(Request $request, bool $creating = true): array
    {
        return $request->validate([
            'case_id' => ['nullable', 'integer', 'exists:cases,id'],
            'hearing_id' => ['nullable', 'integer', 'exists:hearings,id'],
            'title' => [$creating ? 'required' : 'sometimes', 'string', 'max:255'],
            'remind_at' => [$creating ? 'required' : 'sometimes', 'date'],
            'done' => ['nullable', 'boolean'],
        ]);
    }
}
