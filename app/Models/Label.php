<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Label extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'issue_id',
    ];

    /**
     * Get the issue that owns the label
     */
    public function issue(): BelongsTo
    {
        return $this->belongsTo(Issue::class);
    }
}
