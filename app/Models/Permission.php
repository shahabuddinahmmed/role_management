<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory;
    protected $guarded = [];

    //This is relational part start
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_permission');
    }
    //This is relational part end

    // This is functional part start
    public static function getRecords($search = null, $itemsPerPage = 10, $sortOrder = 'asc')
    {
        if (!in_array($sortOrder, ['asc', 'desc'])) {
            $sortOrder = 'asc'; // Fallback to 'asc' if invalid
        }
    
        $query = self::where('is_delete', 0);
    
        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }
    
        // Apply sorting
        $query->orderBy('name', $sortOrder);
        
        return $query->paginate($itemsPerPage);
    }

    public static function getRecord($id){
        return self::findOrFail($id);
    }

    public static function createPermission(array $data)
    {
        return self::create($data);
    }

    public function updatePermission(array $data)
    {
        return $this->update($data);
    }

    public static function getGroupByPermissions() {
        $permissions = self::select('*', \DB::raw('count(*) as total'))
            ->where('is_delete', 0)
            ->groupBy('group_by')
            ->get();
    
        return $permissions->map(function ($permission) {
            $permissionGroups = self::where('group_by', $permission->group_by)->get();
    
            return [
                'id' => $permission->id,
                'name' => $permission->name,
                'group' => $permissionGroups->map(function ($group) {
                    return [
                        'id' => $group->id,
                        'name' => $group->name,
                    ];
                }),
            ];
        });
    }
    // This is functional part start
}
