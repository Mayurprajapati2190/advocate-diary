<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'team_id', 'client_id', 'case_number', 'title', 'court', 'case_type',
    'filing_date', 'status', 'stage', 'opposite_party', 'notes', 'next_date',
])]
class CaseFile extends Model
{
    protected $table = 'cases';

    protected function casts(): array
    {
        return [
            'filing_date' => 'date:Y-m-d',
            'next_date' => 'date:Y-m-d',
        ];
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function hearings(): HasMany
    {
        return $this->hasMany(Hearing::class, 'case_id');
    }

    public function fees(): HasMany
    {
        return $this->hasMany(Fee::class, 'case_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class, 'case_id');
    }

    public function diaryEntries(): HasMany
    {
        return $this->hasMany(DiaryEntry::class, 'case_id');
    }
}
