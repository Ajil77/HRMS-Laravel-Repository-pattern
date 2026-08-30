<?php

namespace App\Models;

use App\Enum\PriorityData;
use App\Enum\StatusData;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'project_name',
        'logo',
        'start_date',
        'end_date',
        'priority',
        'status',
        'project_value',
        'price_type',
        'description',
        'file_name',
    ];

    public function projectMembers()
    {
        return $this->belongsToMany(User::class, 'project_member', 'project_id', 'user_id');
    }

    public function projectManagers()
    {
        return $this->belongsToMany(User::class, 'project_manager', 'project_id', 'user_id');
    }

    public function projectTls()
    {
        return $this->belongsToMany(User::class, 'project_lead', 'project_id', 'user_id');
    }

    public function projectClients()
    {
        return $this->belongsToMany(User::class, 'project_client', 'project_id', 'user_id');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    protected $casts = [
        'status' => StatusData::class,
        'priority' => PriorityData::class,
    ];

    // public function scopeProjectActive(Builder $query): Builder
    // {
    //     return $query->where('status', StatusData::ACTIVE->value);
    // }

    public function scopeProjectActive(Builder $query): Builder
    {
        return $query->where('status', StatusData::ACTIVE);
    }
}
