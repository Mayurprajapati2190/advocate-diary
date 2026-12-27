<?php

namespace App\Http\Controllers\Api;

use App\Models\Fee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FeeController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = Fee::query()
            ->with('case')
            ->where('team_id', $this->teamId($request))
            ->latest('fee_date');

        if ($request->filled('case_id')) {
            $query->where('case_id', $request->integer('case_id'));
        }

        return response()->json($query->get());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validated($request);
        $data['team_id'] = $this->teamId($request);

        return response()->json(Fee::query()->create($data)->load('case'), 201);
    }

    public function update(Request $request, Fee $fee): JsonResponse
    {
        abort_unless($fee->team_id === $this->teamId($request), 404);
        $fee->update($this->validated($request));

        return response()->json($fee->fresh()->load('case'));
    }

    public function destroy(Request $request, Fee $fee): JsonResponse
    {
        abort_unless($fee->team_id === $this->teamId($request), 404);
        $fee->delete();

        return response()->json(['message' => 'Deleted']);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'case_id' => ['required', 'integer', 'exists:cases,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'type' => ['nullable', 'string', 'max:50'],
            'status' => ['nullable', 'string', 'max:50'],
            'fee_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);
    }
}
