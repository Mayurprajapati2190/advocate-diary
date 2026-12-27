<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['team_id', 'case_id', 'hearing_date', 'court', 'purpose', 'result', 'next_date'])]
class Hearing extends Model
{
    protected function casts(): array
    {
        return [
            'hearing_date' => 'date:Y-m-d',
            'next_date' => 'date:Y-m-d',
        ];
    }

    public function case(): BelongsTo
    {
        return $this->belongsTo(CaseFile::class, 'case_id');
    }
}
