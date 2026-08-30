<?php

namespace App\Models;

use App\Enum\StatusData;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Profile extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'user_name',
        'phone_number',
        'avatar',
        'joining_date',
        'birth_date',
        'about',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', StatusData::ACTIVE);
    }

    public function scopeDisabled($query)
    {
        return $query->where('status', StatusData::DISABLE);
    }

    protected $casts = [
        'status' => StatusData::class,
    ];
}
