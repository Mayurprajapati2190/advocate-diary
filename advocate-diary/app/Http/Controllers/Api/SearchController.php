<?php

namespace App\Http\Controllers\Api;

use App\Models\CaseFile;
use App\Models\Client;
use App\Models\DiaryEntry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends ApiController
{
    public function __invoke(Request $request): JsonResponse
    {
        $term = $request->string('q')->toString();
        $teamId = $this->teamId($request);

        if ($term === '') {
            return response()->json(['cases' => [], 'clients' => [], 'diary' => []]);
        }

        return response()->json([
            'cases' => CaseFile::query()
                ->with('client')
                ->where('team_id', $teamId)
                ->where(function ($query) use ($term) {
                    $query->where('title', 'like', "%{$term}%")
                        ->orWhere('case_number', 'like', "%{$term}%");
                })
                ->limit(20)
                ->get(),
            'clients' => Client::query()
                ->where('team_id', $teamId)
                ->where(function ($query) use ($term) {
                    $query->where('name', 'like', "%{$term}%")
                        ->orWhere('phone', 'like', "%{$term}%");
                })
                ->limit(20)
                ->get(),
            'diary' => DiaryEntry::query()
                ->where('team_id', $teamId)
                ->where(function ($query) use ($term) {
                    $query->where('title', 'like', "%{$term}%")
                        ->orWhere('body', 'like', "%{$term}%");
                })
                ->limit(20)
                ->get(),
        ]);
    }
}
