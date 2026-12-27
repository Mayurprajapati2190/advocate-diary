<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

abstract class WebDiaryController extends Controller
{
    protected function teamId(Request $request): int
    {
        $user = $request->user();
        $teamId = $user?->current_team_id ?: $user?->personalTeam()?->id;

        abort_unless($teamId, 403, 'No chamber team is assigned to this user.');

        return (int) $teamId;
    }

    protected function authorizeTeam(int $recordTeamId, Request $request): void
    {
        abort_unless($recordTeamId === $this->teamId($request), 404);
    }

    protected function teamCaseRule(Request $request, bool $required = false): array
    {
        return [
            $required ? 'required' : 'nullable',
            'integer',
            Rule::exists('cases', 'id')->where('team_id', $this->teamId($request)),
        ];
    }
}
