<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'last_name',
    ];

    public function studentSubscriptions(): HasMany
    {
        return $this->hasMany(StudentSubscription::class);
    }

    public function subscriptions(): BelongsToMany
    {
        return $this->belongsToMany(Subscription::class, 'student_subscriptions');
    }

    protected function casts(): array
    {
        return [
            'name' => 'string',
            'last_name' => 'string',
        ];
    }
}
