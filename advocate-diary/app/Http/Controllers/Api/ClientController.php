<?php

namespace App\Http\Controllers\Api;

use App\Models\Client;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClientController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = Client::query()
            ->where('team_id', $this->teamId($request))
            ->withCount('cases')
            ->orderBy('name');

        if ($search = $request->string('q')->toString()) {
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        return response()->json($query->get());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validated($request);
        $data['team_id'] = $this->teamId($request);

        return response()->json(Client::query()->create($data), 201);
    }

    public function show(Request $request, Client $client): JsonResponse
    {
        $this->authorizeTeam($request, $client->team_id);

        return response()->json($client->loadCount('cases'));
    }

    public function update(Request $request, Client $client): JsonResponse
    {
        $this->authorizeTeam($request, $client->team_id);
        $client->update($this->validated($request));

        return response()->json($client->fresh());
    }

    public function destroy(Request $request, Client $client): JsonResponse
    {
        $this->authorizeTeam($request, $client->team_id);
        $client->delete();

        return response()->json(['message' => 'Deleted']);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);
    }

    private function authorizeTeam(Request $request, int $teamId): void
    {
        abort_unless($teamId === $this->teamId($request), 404);
    }
}
