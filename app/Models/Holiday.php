<?php

namespace App\Models;

use App\Enum\StatusData;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Holiday extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'holiday_date',
        'end_date',
        'description',
        'status',
    ];

    // relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // public function scopeHolidayActive($query)
    // {
    //     return $query->where('status', StatusData::ACTIVE);
    // }

    protected $casts = [
        'status' => StatusData::class,
    ];
}
