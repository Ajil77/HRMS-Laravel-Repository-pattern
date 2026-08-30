<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobPortal extends Model
{
    //
    use SoftDeletes;

    protected $table = 'job_portals';

    protected $fillable = [
        'user_id',
        'job_image',
        'title',
        'description',
        'catogery',
        'job_type',
        'job_level',
        'experience',
        'qualification',
        'gender',
        'min_salary',
        'max_salary',
        'expire_date',
        'skills',
        'address',
        'country',
        'state',
        'city',
        'zipcode',
        'status',
    ];

    protected function casts()
    {
        return [
            'status' => StatusData::class,
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
