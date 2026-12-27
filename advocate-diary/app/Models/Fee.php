<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['team_id', 'case_id', 'amount', 'type', 'status', 'fee_date', 'notes'])]
class Fee extends Model
{
    protected function casts(): array
    {
        return [
            'amount' => 'float',
            'fee_date' => 'date:Y-m-d',
        ];
    }

    public function case(): BelongsTo
    {
        return $this->belongsTo(CaseFile::class, 'case_id');
    }
}
