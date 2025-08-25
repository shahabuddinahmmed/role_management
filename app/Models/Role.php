<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;
    protected $guarded = [];

    //This is relational part start
    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permissions', 'role_id', 'permission_id');
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
    //This is relational part end

    //This is functional part start

    // Instead of $guarded = [], which allows all attributes to be mass-assigned, 
    // Use $fillable to specify which attributes are mass-assignable. 
    // This is a more secure practice.
    // Adjust the attributes in $fillable according to your database schema
    // protected $fillable = ['name', 'status', 'is_delete'];

    /**
     * Get all active records (where is_delete is 0).
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    // public static function getRecords(){
    //     // return Role::where('status',1)->get();
    //     return self::where('is_delete', 0)->get();
    // }

    // public static function getRecords($search = null)
    // {
    //     $query = self::where('is_delete', 0);

    //     if ($search) {
    //         $query->where('name', 'like', "%{$search}%");
    //     }

    //     return $query->paginate(2);
    // }

    // public static function getRecords($search = null, $itemsPerPage = 10)
    // {
    //     $query = self::where('is_delete', 0);

    //     if ($search) {
    //         $query->where('name', 'like', "%{$search}%");
    //     }

    //     // Return paginated results based on the selected items per page
    //     return $query->paginate($itemsPerPage);
    // }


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

    public static function getAllRecord(){
        return self::where('is_delete', 0)->get();
    }

    /**
     * Get a specific record by ID.
     *
     * @param int $id
     * @return \App\Models\Role
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public static function getRecord($id){
        return self::findOrFail($id);
    }

    /**
     * Create a new role.
     *
     * @param array $data
     * @return \App\Models\Role
     */
    public static function createRole(array $data)
    {
        return self::create($data);
    }

     /**
     * Update an existing role.
     *
     * @param array $data
     * @return bool
     */
    public function updateRole(array $data)
    {
        return $this->update($data);
    }
    //This is functional part end
}
