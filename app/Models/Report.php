<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Report extends Model
{
    use HasFactory;

    /**
     * Hansı sütunların bazaya yazılmasına icazə verildiyini təyin edirik.
     */
    protected $fillable = [
        'user_id',
        'date',
        'ad_spend',
        'income',
    ];

    /**
     * Hesabatın hansı istifadəçiyə aid olduğunu müəyyən edən əlaqə.
     * Bu, "Hər kəs öz səhifəsini görsün" məntiqinin təməlidir.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}