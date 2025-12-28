<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class MentorProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'level',
        'bio',
        'points',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function modules(): BelongsToMany
    {
        return $this->belongsToMany(Module::class, 'mentor_profile_module');
    }

    public function receivedFeedback(): HasManyThrough
    {
        return $this->hasManyThrough(
            SessionFeedback::class,
            MentoringSession::class,
            'mentor_id',
            'mentoring_session_id',
            'user_id',
            'id'
        );
    }
}
