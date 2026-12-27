<?php

namespace App\Http\Controllers\Web;

use App\Models\CaseFile;
use App\Models\Client;
use App\Models\DiaryEntry;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SearchController extends WebDiaryController
{
    public function __invoke(Request $request): Response
    {
        $term = $request->string('q')->toString();
        $teamId = $this->teamId($request);

        $results = [
            'cases' => [],
            'clients' => [],
            'diary' => [],
        ];

        if ($term !== '') {
            $results = [
                'cases' => CaseFile::query()
                    ->with('client')
                    ->where('team_id', $teamId)
                    ->where(function ($query) use ($term) {
                        $query->where('title', 'like', "%{$term}%")
                            ->orWhere('case_number', 'like', "%{$term}%")
                            ->orWhere('opposite_party', 'like', "%{$term}%");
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
                    ->with('case')
                    ->where('team_id', $teamId)
                    ->where(function ($query) use ($term) {
                        $query->where('title', 'like', "%{$term}%")
                            ->orWhere('body', 'like', "%{$term}%");
                    })
                    ->limit(20)
                    ->get(),
            ];
        }

        return Inertia::render('diary/Search', [
            'q' => $term,
            'results' => $results,
        ]);
    }
}
