<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

abstract class ApiController extends Controller
{
    protected function teamId(Request $request): int
    {
        $user = $request->user();
        $teamId = $user?->current_team_id ?: $user?->personalTeam()?->id;

        abort_unless($teamId, 403, 'No chamber team is assigned to this user.');

        return (int) $teamId;
    }
}
