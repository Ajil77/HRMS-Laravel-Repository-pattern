<?php

namespace App\Models;

use Database\Factories\UserFactory;
// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relationships
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_user', 'user_id', 'role_id');
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'permission_user', 'user_id', 'permission_id');
    }

    public function profile()
    {
        return $this->hasOne(Profile::class, 'user_id');
    }

    public function departments()
    {

        return $this->belongsToMany(Department::class, 'department_user', 'user_id', 'department_id');
    }

    public function designations()
    {
        return $this->belongsToMany(Designation::class, 'designation_user', 'user_id', 'designation_id');
    }

    public function holidays()
    {
        return $this->hasMany(Holiday::class);
    }

    public function projectMembers()
    {
        return $this->belongsToMany(Project::class, 'project_member', 'user_id', 'project_id');
    }

    public function projectTls()
    {
        return $this->belongsToMany(Project::class, 'project_lead', 'user_id', 'project_id');
    }

    public function projectManagers()
    {
        return $this->belongsToMany(Project::class, 'project_manager', 'user_id', 'project_id');
    }

    public function projectClients()
    {
        return $this->belongsToMany(Project::class, 'project_client', 'user_id', 'project_id');
    }

    public function projects()
    {
        return $this->hasMany(Project::class, 'user_id');
    }

    public function TaskUsers()
    {
        return $this->hasMany(Task::class, 'task_member', 'user_id', 'task_id');
    }

    public function TaskMembers()
    {
        return $this->hasMany(Task::class, 'task_user', 'user_id', 'task_id');
    }

    public function attendances()
    {
        return $this->haMany(Attendance::class);
    }

    // public function hasPermission(string|array $permissionName): bool
    // {
    //     return $this->roles()->whereHas('permissions', function ($query) use ($permissionName) {
    //         $query->whereIn('name', (array) $permissionName);
    //     })->exists();
    // }
    public function jobportal()
    {
        return $this->hasMany(JobPortal::class);
    }

    public function hasPermission(string|array $permissionName): bool
    {
        $permissions = (array) $permissionName;

        // 1. Check via Roles (Safe for Department & Designation modules)
        $hasRolePermission = $this->roles()->whereHas('permissions', function ($query) use ($permissions) {
            $query->whereIn('name', $permissions);
        })->exists();

        if ($hasRolePermission) {
            return true;
        }

        return $this->permissions()->whereIn('name', $permissions)->exists();
    }

    public function hasRole(string $roleName): bool
    {
        return $this->roles()->where('name', $roleName)->exists();
    }
}
