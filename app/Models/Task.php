<?php

namespace App\Models;

use App\Enum\PriorityData;
use App\Enum\TaskStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    //
    use SoftDeletes;

    protected $fillable = [
        'project_id',
        'title',
        'due_date',
        'status',
        'priority',
        'description',
        'file_name',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id'); // id mention akumbo aanu show avunth

    }

    public function taskUsers()
    {
        return $this->belongsToMany(User::class, 'task_user', 'task_id', 'user_id');
    }

    public function taskMembers()
    {
        return $this->belongsToMany(User::class, 'task_member', 'task_id', 'user_id');
    }

    protected $casts = [
        'status' => TaskStatus::class,
        'priority' => PriorityData::class,
    ];
}
