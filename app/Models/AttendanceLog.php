<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AttendanceLog extends Model
{
    use SoftDeletes;

    protected $table = 'attendance_logs';

    protected $fillable = [
        'user_id',
        'punch_in',
        'punch_out',
        'date',
    ];

    // avisham indel matram relationship set akiya mathi
}
