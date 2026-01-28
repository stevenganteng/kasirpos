<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = [
        'name',
        'display_name',
        'group',
        'description',
    ];

    /**
     * Get all role permissions for this permission
     */
    public function rolePermissions()
    {
        return $this->hasMany(RolePermission::class);
    }

    /**
     * Check if a role has this permission
     */
    public function hasRole($role)
    {
        return $this->rolePermissions()->where('role', $role)->exists();
    }

    /**
     * Get permissions grouped by group
     */
    public static function grouped()
    {
        return self::orderBy('group')->orderBy('display_name')->get()->groupBy('group');
    }
}
