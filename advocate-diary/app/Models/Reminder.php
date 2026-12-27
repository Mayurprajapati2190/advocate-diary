<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['team_id', 'case_id', 'hearing_id', 'title', 'remind_at', 'done'])]
class Reminder extends Model
{
    protected $appends = ['status', 'remind_at_label'];

    protected function casts(): array
    {
        return [
            'remind_at' => 'datetime:Y-m-d H:i:s',
            'done' => 'boolean',
        ];
    }

    protected function status(): Attribute
    {
        return Attribute::get(function (): string {
            if ($this->done) {
                return 'done';
            }

            if ($this->remind_at?->lt(now()->startOfDay())) {
                return 'overdue';
            }

            if ($this->remind_at?->isToday()) {
                return 'today';
            }

            return 'upcoming';
        });
    }

    protected function remindAtLabel(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->remind_at?->timezone(config('app.timezone'))->format('d M Y, h:i A'));
    }

    public function case(): BelongsTo
    {
        return $this->belongsTo(CaseFile::class, 'case_id');
    }

    public function hearing(): BelongsTo
    {
        return $this->belongsTo(Hearing::class);
    }
}
