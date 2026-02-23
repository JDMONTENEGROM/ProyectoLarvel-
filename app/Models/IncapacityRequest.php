<?php

namespace App\Models;

use App\Observers\IncapacityRequestObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[ObservedBy([IncapacityRequestObserver::class])]
class IncapacityRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'employee_name',
        'employee_id',
        'start_date',
        'end_date',
        'incapacity_type',
        'diagnosis',
        'medical_support_file',
        'additional_observations',
        'status',
        'supervisor_comments',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'diagnosis' => 'encrypted',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
