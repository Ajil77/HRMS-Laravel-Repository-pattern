<?php

namespace App\Models;

use App\Enum\StatusData;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // for pest unit testing

class Department extends Model
{
    //
    use HasFactory ,SoftDeletes;

    protected $fillable = [
        'department_name',
        'description',
        'status',
    ];

    // Relationships
    public function designations()
    {
        return $this->hasMany(Designation::class);
    }

    public function users()
    {
        return $this->hasMany(User::class, 'department_user', 'department_id', 'user_id');
    }

    protected $casts = [
        'status' => StatusData::class,
    ];

    public function scopeActive($query)
    {
        return $query->where('status', StatusData::ACTIVE);
    }
}
