<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Subscription extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'grade',
        'price',
    ];

    public function studentSubscriptions(): HasMany
    {
        return $this->hasMany(StudentSubscription::class);
    }

    public function subjectSubscriptions(): HasMany
    {
        return $this->hasMany(SubjectSubscription::class);
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'student_subscriptions');
    }

    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'subject_subscriptions');
    }

    protected function casts(): array
    {
        return [
            'grade' => 'string',
            'price' => 'decimal:2',
        ];
    }
}
