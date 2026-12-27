<?php

namespace App\Http\Controllers\Web;

use App\Models\CaseFile;
use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends WebDiaryController
{
    public function index(Request $request): Response
    {
        $teamId = $this->teamId($request);

        return Inertia::render('diary/Documents', [
            'documents' => Document::query()
                ->with('case')
                ->where('team_id', $teamId)
                ->latest()
                ->get(),
            'cases' => CaseFile::query()->where('team_id', $teamId)->orderBy('title')->get(['id', 'title', 'case_number']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'case_id' => $this->teamCaseRule($request, true),
            'file' => ['required', 'file', 'max:10240'],
        ]);

        $case = CaseFile::query()->findOrFail($data['case_id']);
        $this->authorizeTeam($case->team_id, $request);

        $file = $request->file('file');
        $path = $file->store('documents/'.$case->team_id, 'local');

        Document::query()->create([
            'team_id' => $case->team_id,
            'case_id' => $case->id,
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime' => $file->getClientMimeType(),
            'size' => $file->getSize(),
        ]);

        return back()->with('success', 'Document uploaded.');
    }

    public function download(Request $request, string $current_team, Document $document): StreamedResponse
    {
        $this->authorizeTeam($document->team_id, $request);

        return Storage::disk('local')->download($document->path, $document->original_name);
    }

    public function destroy(Request $request, string $current_team, Document $document): RedirectResponse
    {
        $this->authorizeTeam($document->team_id, $request);
        Storage::disk('local')->delete($document->path);
        $document->delete();

        return back()->with('success', 'Document deleted.');
    }
}
