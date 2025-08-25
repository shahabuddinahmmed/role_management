<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\RoleRequest;
use App\Models\Role;
use App\Models\Permission;
use App\Models\RolePermission;
use Carbon\Carbon;
use Auth;

class RoleController extends Controller
{
    // public function list(Request $request){
    //     // dd("role_list");
    //     $data['roles'] = Role::getRecords(); 
    //     // dd($data['roles']);
    //     return view('panel.roles.list', $data);
    // }

    // public function list(Request $request){
    //     $search = $request->input('search'); // Get the search query from the request

    //     // Call the getRecords method on the Role model
    //     $roles = Role::getRecords($search);

    //     // Pass the data to the view
    //     return view('panel.roles.list', ['roles' => $roles, 'search' => $search]);
    // }

    // public function list(Request $request)
    // {
    //     // Get the search query and the number of items per page from the request
    //     $search = $request->input('search');
    //     $itemsPerPage = $request->input('items_per_page', 10); // Default to 10 items per page

    //     // Call the getRecords method on the Role model
    //     $roles = Role::getRecords($search, $itemsPerPage);

    //     // Pass the data to the view, including the current search and items per page values
    //     return view('panel.roles.list', [
    //         'roles' => $roles, 
    //         'search' => $search, 
    //         'items_per_page' => $itemsPerPage
    //     ]);
    // }

    public function list(Request $request)
    {
        $search = $request->input('search');
        $itemsPerPage = $request->input('items_per_page', 10); 
        $sortOrder = $request->input('sort_order', 'asc');
        
        if (!in_array($sortOrder, ['asc', 'desc'])) {
            $sortOrder = 'asc'; // Fallback to 'asc' if an invalid value is provided
        }
        
        $roles = Role::getRecords($search, $itemsPerPage, $sortOrder);
       
        return view('panel.roles.list', [
            'roles' => $roles, 
            'search' => $search, 
            'items_per_page' => $itemsPerPage,
            'sort_order' => $sortOrder
        ]);
    }


    public function add(){
        $permissionRole = RolePermission::getPermission('role', Auth::user()->role_id);
        if(empty($permissionRole)){
            session()->flash('alert', [
                'type' => 'danger',
                'title' => 'Warning!',
                'message' => 'You have no permission to access this route.'
            ]);
            return redirect()->route('dashboard');
        }
        
        $getPermissions = Permission::getGroupByPermissions();
        // dd($getPermissions);
        $data['getPermissions'] = $getPermissions;
        return view('panel.roles.add', $data);
    }
    
    public function insert(RoleRequest $request)
    {
        try {
            $role = Role::create(['name' => $request->name]);

            if ($request->has('permission_id')) {
                $role->permissions()->attach($request->permission_id);
            }

            session()->flash('alert', [
                'type' => 'success',
                'title' => 'Success!',
                'message' => 'Role Created Successfully.'
            ]);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            session()->flash('alert', [
                'type' => 'danger',
                'title' => 'Error!',
                'message' => 'An error occurred: ' . $e->getMessage()
            ]);
        }


        return redirect()->route('role_list');
    }

    public function edit($id)
    {
        $data['role'] = Role::getRecord($id);
        $data['getPermissions'] = Permission::getGroupByPermissions();
        return view('panel.roles.edit', $data);
    }

    public function update(RoleRequest $request, $id)
    {
        try {
            $role = Role::findOrFail($id);
            $role->name = $request->name;
            $role->save();
    
            // Handle permissions
            if ($request->has('permission_id')) {
                // Sync the provided permissions
                $role->permissions()->sync($request->permission_id);
            } else {
                // Detach all permissions and show warning
                $role->permissions()->detach();
                session()->flash('alert', [
                    'type' => 'warning',
                    'title' => 'Warning!',
                    'message' => 'Please set up permissions for this role.'
                ]);
            }
    
            session()->flash('alert', [
                'type' => 'success',
                'title' => 'Success!',
                'message' => 'Role Updated Successfully.'
            ]);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            session()->flash('alert', [
                'type' => 'danger',
                'title' => 'Error!',
                'message' => 'An error occurred: ' . $e->getMessage()
            ]);
        }


        return redirect()->route('role_list');
    }
    
    public function changeStatus($id){
        // dd($id);
        try {
            $role = Role::findOrFail($id);
         
            $role->updateRole([
                'status' => !$role->status
            ]);
    
            // Flash success message
            session()->flash('alert', [
                'type' => 'success',
                'title' => 'Success!',
                'message' => 'Role Status Change successfully.'
            ]);
    
        } catch (\Exception $e) {
            // Log error if any exception occurs
            Log::error($e->getMessage());
    
            // Flash error message
            session()->flash('alert', [
                'type' => 'danger',
                'title' => 'Error!',
                'message' => 'An error occurred: ' . $e->getMessage()
            ]);
        }
    
        // Redirect back to the role list
        return redirect()->route('role_list');
    }
    
    public function delete($id){
        // dd($id);
        try {
            // Find the role by ID or throw a 404 error
            $role = Role::findOrFail($id);
    
            // Update the is_delete field to 0 (deactivate)
            $role->updateRole([
                'is_delete' => 1
            ]);
    
            // Flash success message
            session()->flash('alert', [
                'type' => 'success',
                'title' => 'Deactivated!',
                'message' => 'Role deactivated successfully.'
            ]);
    
        } catch (\Exception $e) {
            // Log error if any exception occurs
            Log::error($e->getMessage());
    
            // Flash error message
            session()->flash('alert', [
                'type' => 'danger',
                'title' => 'Error!',
                'message' => 'An error occurred: ' . $e->getMessage()
            ]);
        }
    
        // Redirect back to the role list
        return redirect()->route('role_list');
    }

    public function exportRole(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $format = $request->input('format', 'csv'); // Default to CSV if not specified

        $query = Role::where('is_delete', 0);

        if ($startDate && $endDate) {
            $startDate = Carbon::parse($startDate)->startOfDay();
            $endDate = Carbon::parse($endDate)->endOfDay();

            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        $roles = $query->get();

        if ($format === 'excel') {
            return $this->exportToExcel($roles);
        } else {
            return $this->exportToCsv($roles);
        }
    }

    protected function exportToCsv($roles)
    {
        $csvFileName = 'roles_export_' . now()->format('YmdHis') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $csvFileName . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($roles) {
            $handle = fopen('php://output', 'w');

            // Add CSV header
            if ($roles->count() > 0) {
                fputcsv($handle, ['ID', 'Name', 'Status', 'Created At', 'Updated At']);
            }

            // Add CSV rows
            foreach ($roles as $role) {
                fputcsv($handle, [
                    $role->id,
                    $role->name,
                    $role->status === 1 ? 'Active' : 'Inactive',
                    $role->created_at->format('Y-m-d H:i:s'),
                    $role->updated_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    protected function exportToExcel($roles)
    {
        $excelFileName = 'roles_export_' . now()->format('YmdHis') . '.xls';

        $headers = [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="' . $excelFileName . '"',
        ];

        return response()->stream(function () use ($roles) {
            $handle = fopen('php://output', 'w');

            // Add Excel (XLS) headers
            fwrite($handle, "ID\tName\tStatus\tCreated At\tUpdated At\n");

            foreach ($roles as $role) {
                fwrite($handle, "{$role->id}\t{$role->name}\t" . ($role->status === 1 ? 'Active' : 'Inactive') . "\t{$role->created_at->format('Y-m-d H:i:s')}\t{$role->updated_at->format('Y-m-d H:i:s')}\n");
            }

            fclose($handle);
        }, 200, $headers);
    }

}
