<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\PermissionRequest;
use App\Models\Permission;

class PermissionController extends Controller
{
    public function list(Request $request)
    {
        $search = $request->input('search');
        $itemsPerPage = $request->input('items_per_page', 10); 
        $sortOrder = $request->input('sort_order', 'asc');
        
        if (!in_array($sortOrder, ['asc', 'desc'])) {
            $sortOrder = 'asc'; // Fallback to 'asc' if an invalid value is provided
        }
        
        $permissions = Permission::getRecords($search, $itemsPerPage, $sortOrder);
       
        return view('panel.permissions.list', [
            'permissions' => $permissions, 
            'search' => $search, 
            'items_per_page' => $itemsPerPage,
            'sort_order' => $sortOrder
        ]);
    }

    public function add(){
        return view("panel.permissions.add");
    }

    public function store(PermissionRequest $request){
        // dd($request);
        try {
            Permission::createPermission([
                'name' => $request->permission_title,
                'slug' => $request->slug,
                'group_by' => $request->group_by,
            ]);

            session()->flash('alert', [
                'type' => 'success',
                'title' => 'Success!',
                'message' => 'Permission is Created Successfully.'
            ]);

        } catch (\Exception $e) {
            Log::error($e->getMessage());
            session()->flash('alert', [
                'type' => 'danger',
                'title' => 'Error!',
                'message' => 'An error occurred: ' . $e->getMessage()
            ]);
        }

        // Redirect or send response
        return redirect()->route('permission_list');
    }

    public function edit($id){
        // dd($id);
        $data['permission'] = Permission::getRecord($id); 
        return view('panel.permissions.edit', $data);
    }

    public function update(PermissionRequest $request, $id)
    {
        try {
            $permission = Permission::findOrFail($id);
            $permission->updatePermission([
                'name' => $request->name
            ]);

            session()->flash('alert', [
                'type' => 'success',
                'title' => 'Updated!',
                'message' => 'Permission Updated Successfully.'
            ]);
        } catch (\Exception $e) {
            Log::error($e->getMessage()); // Log the error
            session()->flash('alert', [
                'type' => 'danger',
                'title' => 'Error!',
                'message' => 'An error occurred: ' . $e->getMessage()
            ]);
        }

        return redirect()->route('permission_list');
    }
    
    public function changeStatus($id){
        // dd($id);
        try {
            $permission = Permission::findOrFail($id);
         
            $permission->updatePermission([
                'status' => !$permission->status
            ]);
    
            // Flash success message
            session()->flash('alert', [
                'type' => 'success',
                'title' => 'Success!',
                'message' => 'Permission Status Change successfully.'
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
        return redirect()->route('permission_list');
    }
    
    public function delete($id){
        // dd($id);
        try {
            // Find the role by ID or throw a 404 error
            $permission = Permission::findOrFail($id);
    
            // Update the is_delete field to 0 (deactivate)
            $permission->updatePermission([
                'is_delete' => 1
            ]);
    
            // Flash success message
            session()->flash('alert', [
                'type' => 'success',
                'title' => 'Deactivated!',
                'message' => 'Permission deactivated successfully.'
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
        return redirect()->route('permission_list');
    }

    public function exportPermission(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $format = $request->input('format', 'csv'); // Default to CSV if not specified

        $query = Permission::where('is_delete', 0);

        if ($startDate && $endDate) {
            $startDate = Carbon::parse($startDate)->startOfDay();
            $endDate = Carbon::parse($endDate)->endOfDay();

            $query->whereBetween('created_at', [$startDate, $endDate]);
        }

        $permissions = $query->get();

        if ($format === 'excel') {
            return $this->exportToExcel($permissions);
        } else {
            return $this->exportToCsv($permissions);
        }
    }

    protected function exportToCsv($permissions)
    {
        $csvFileName = 'permission_export_' . now()->format('YmdHis') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $csvFileName . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($permissions) {
            $handle = fopen('php://output', 'w');

            // Add CSV header
            if ($permissions->count() > 0) {
                fputcsv($handle, ['ID', 'Name', 'Status', 'Created At', 'Updated At']);
            }

            // Add CSV rows
            foreach ($permissions as $permission) {
                fputcsv($handle, [
                    $permission->id,
                    $permission->name,
                    $permission->status === 1 ? 'Active' : 'Inactive',
                    $permission->created_at->format('Y-m-d H:i:s'),
                    $permission->updated_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    protected function exportToExcel($permissions)
    {
        $excelFileName = 'permission_export_' . now()->format('YmdHis') . '.xls';

        $headers = [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="' . $excelFileName . '"',
        ];

        return response()->stream(function () use ($permissions) {
            $handle = fopen('php://output', 'w');

            // Add Excel (XLS) headers
            fwrite($handle, "ID\tName\tStatus\tCreated At\tUpdated At\n");

            foreach ($permission as $permission) {
                fwrite($handle, "{$permission->id}\t{$permission->name}\t" . ($permission->status === 1 ? 'Active' : 'Inactive') . "\t{$permission->created_at->format('Y-m-d H:i:s')}\t{$permission->updated_at->format('Y-m-d H:i:s')}\n");
            }

            fclose($handle);
        }, 200, $headers);
    }
}
