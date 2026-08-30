<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    //

    protected $fillable = [
        'name',
        'display_name',
        'description',
    ];

    // Relationships

    public function users()
    {
        return $this->belongsToMany(User::class, 'role_user', 'role_id', 'user_id');
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'permission_role', 'role_id', 'permission_id');
    }

    // creating give permission function
    // public function givePermissions(array $permissions): void
    // {
    //     // Extracts the ID from each Permission object and syncs them without overwriting old ones
    //     $ids = collect($permissions)->pluck('id')->toArray();
    //     $this->permissions()->syncWithoutDetaching($ids);
    // }

    public function givePermissions(array $permissions): void
    {
        $ids = collect($permissions)->pluck('id')->toArray();
        $this->permissions()->sync($ids);
    }
}
