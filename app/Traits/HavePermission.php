<?php

namespace App\Traits;

use App\Models\RolePermission;
use Auth;

trait HavePermission
{
    public function actionPermission($slug)
    {
        $permission = RolePermission::getPermission($slug, Auth::user()->role_id);
        return $permission;
    }

    public function routePermission($slug)
    {
        $permission = RolePermission::getPermission($slug, Auth::user()->role_id);
        
        if (empty($permission)) {
            session()->flash('alert', [
                'type' => 'danger',
                'title' => 'Warning!',
                'message' => 'You have no permission to access this route : ('.$slug.')  ',
            ]);
            
            return redirect()->route('dashboard');
        }
        
        return true;
    }
}
