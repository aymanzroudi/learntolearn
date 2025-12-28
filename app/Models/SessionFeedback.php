<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SessionFeedback extends Model
{
    use HasFactory;

    protected $table = 'session_feedback';

    protected $fillable = [
        'mentoring_session_id',
        'rating',
        'comment',
        'resolution',
    ];

    public function mentoringSession(): BelongsTo
    {
        return $this->belongsTo(MentoringSession::class);
    }
}
