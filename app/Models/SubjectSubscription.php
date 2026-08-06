<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

final class SubjectSubscription extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'subject_subscriptions';

    protected $fillable = [
        'subject_id',
        'subscription_id',
    ];

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    protected function casts(): array
    {
        return [
            'subject_id' => 'integer',
            'subscription_id' => 'integer',
        ];
    }
}
