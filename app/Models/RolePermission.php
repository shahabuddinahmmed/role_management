<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RolePermission extends Model
{
    use HasFactory;
    
    static public function getPermission($slug, $role_id){
        $permissions = self::select('role_permissions.id')
                        ->join('permissions', 'permissions.id', '=', 'role_permissions.permission_id')
                        ->where('role_permissions.role_id', $role_id)
                        ->where('permissions.slug', $slug)
                        ->count();
        // dd($permissions);
        return $permissions;
    }
}
