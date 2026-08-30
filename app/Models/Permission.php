<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    //
    protected $table = 'permissions';

    protected $fillable = [
        'name',
        'display_name',
        'description',
    ];

    // Relationships

    public function users()
    {
        return $this->hasMany(User::class, 'permission_user', 'permission_id', 'user_id');
    }

    public function roles()
    {
        return $this->hasMany(User::class, 'permission_role', 'permission_id', 'role_id');
    }
}
