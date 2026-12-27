<?php

namespace App\Support;

use App\Models\CaseFile;
use App\Models\Hearing;
use App\Models\Reminder;
use Carbon\Carbon;

class HearingReminderSync
{
    public function syncHearing(Hearing $hearing): void
    {
        $hearing->loadMissing('case');
        $caseTitle = $hearing->case?->title ?: 'Hearing';
        $purpose = $hearing->purpose ?: 'Listed';

        $this->upsert(
            [
                'team_id' => $hearing->team_id,
                'hearing_id' => $hearing->id,
            ],
            [
                'case_id' => $hearing->case_id,
                'title' => "{$caseTitle}: {$purpose}",
                'remind_at' => Carbon::parse($hearing->hearing_date)->setTime(9, 30),
            ],
        );

        if ($hearing->next_date) {
            $this->syncCaseNextDate($hearing->case ?? CaseFile::query()->find($hearing->case_id), $hearing->id);
        }
    }

    public function syncCaseNextDate(?CaseFile $case, ?int $hearingId = null): void
    {
        if (! $case?->next_date) {
            return;
        }

        $this->upsert(
            [
                'team_id' => $case->team_id,
                'case_id' => $case->id,
                'title' => 'Next date: '.$case->title,
            ],
            [
                'hearing_id' => $hearingId,
                'remind_at' => Carbon::parse($case->next_date)->setTime(9, 30),
            ],
        );
    }

    private function upsert(array $match, array $values): void
    {
        $reminder = Reminder::query()->firstOrNew($match);
        $reminder->fill($values);

        if (! $reminder->exists) {
            $reminder->done = false;
        }

        $reminder->save();
    }
}
