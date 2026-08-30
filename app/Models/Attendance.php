<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Attendance extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'punch_in',
        'punch_out',
        'date',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date', // Automatically casts the date string to a Carbon instance
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
