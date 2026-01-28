<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RolePermission extends Model
{
    protected $fillable = [
        'role',
        'permission_id',
    ];

    /**
     * Get the permission
     */
    public function permission()
    {
        return $this->belongsTo(Permission::class);
    }

    /**
     * Check if role has permission
     */
    public static function hasPermission($role, $permissionName)
    {
        return self::where('role', $role)
            ->whereHas('permission', function($query) use ($permissionName) {
                $query->where('name', $permissionName);
            })
            ->exists();
    }

    /**
     * Get all permissions for a role
     */
    public static function getRolePermissions($role)
    {
        return self::where('role', $role)
            ->with('permission')
            ->get()
            ->filter(function($rp) {
                return $rp->permission !== null;
            })
            ->pluck('permission.name')
            ->toArray();
    }
}
