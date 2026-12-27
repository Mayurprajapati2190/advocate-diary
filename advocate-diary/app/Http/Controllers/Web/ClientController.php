<?php

namespace App\Http\Controllers\Web;

use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ClientController extends WebDiaryController
{
    public function index(Request $request): Response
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

        return Inertia::render('diary/Clients', [
            'clients' => $query->get(),
            'filters' => ['q' => $request->string('q')->toString()],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['team_id'] = $this->teamId($request);
        Client::query()->create($data);

        return back()->with('success', 'Client saved.');
    }

    public function update(Request $request, string $current_team, Client $client): RedirectResponse
    {
        $this->authorizeTeam($client->team_id, $request);
        $client->update($this->validated($request));

        return back()->with('success', 'Client updated.');
    }

    public function destroy(Request $request, string $current_team, Client $client): RedirectResponse
    {
        $this->authorizeTeam($client->team_id, $request);
        $client->delete();

        return back()->with('success', 'Client deleted.');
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
}
