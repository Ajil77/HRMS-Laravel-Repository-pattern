<?php

namespace App\Models;

use App\Enum\StatusData;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Designation extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'department_id',
        'designation_name',
        'description',
        'status',
    ];

    // Relationships
    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id'); // id mention akumbo aanu show avunth

    }

    public function users()
    {
        return $this->hasMany(User::class, 'designation_user', 'designation_id', 'user_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', StatusData::ACTIVE);
    }

    protected $casts = [
        'status' => StatusData::class,
    ];
}
