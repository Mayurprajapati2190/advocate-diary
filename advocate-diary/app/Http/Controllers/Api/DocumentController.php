<?php

namespace App\Http\Controllers\Api;

use App\Models\CaseFile;
use App\Models\Document;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = Document::query()
            ->where('team_id', $this->teamId($request))
            ->latest();

        if ($request->filled('case_id')) {
            $query->where('case_id', $request->integer('case_id'));
        }

        return response()->json($query->get());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'case_id' => ['required', 'integer', 'exists:cases,id'],
            'file' => ['required', 'file', 'max:10240'],
        ]);

        $case = CaseFile::query()->findOrFail($data['case_id']);
        abort_unless($case->team_id === $this->teamId($request), 404);

        $file = $request->file('file');
        $path = $file->store('documents/'.$case->team_id, 'local');

        $document = Document::query()->create([
            'team_id' => $case->team_id,
            'case_id' => $case->id,
            'path' => $path,
            'original_name' => $file->getClientOriginalName(),
            'mime' => $file->getClientMimeType(),
            'size' => $file->getSize(),
        ]);

        return response()->json($document, 201);
    }

    public function download(Request $request, Document $document): StreamedResponse
    {
        abort_unless($document->team_id === $this->teamId($request), 404);

        return Storage::disk('local')->download($document->path, $document->original_name);
    }

    public function destroy(Request $request, Document $document): JsonResponse
    {
        abort_unless($document->team_id === $this->teamId($request), 404);
        Storage::disk('local')->delete($document->path);
        $document->delete();

        return response()->json(['message' => 'Deleted']);
    }
}
