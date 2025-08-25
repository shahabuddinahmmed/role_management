<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\UserRequest;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\Role;
use Hash;
use App\Traits\HavePermission;

class UserController extends Controller
{
    use HavePermission;

    public function index(Request $request)
    {
        $search = $request->input('search');
        $itemsPerPage = $request->input('items_per_page', 10); 
        $sortOrder = $request->input('sort_order', 'asc');
        
        if (!in_array($sortOrder, ['asc', 'desc'])) {
            $sortOrder = 'asc'; // Fallback to 'asc' if an invalid value is provided
        }
        
        $users = User::getRecords($search, $itemsPerPage, $sortOrder);
       
        return view('panel.users.list', [
            'users' => $users, 
            'search' => $search, 
            'items_per_page' => $itemsPerPage,
            'sort_order' => $sortOrder,
            'controller' => $this // Pass the controller instance to check actionPermission
        ]);
    }

    public function create()
    {
        // This part is used to check route permission start
        $permissionCheck = $this->routePermission('add-user');

        // If permission is denied, return the redirect response
        if ($permissionCheck instanceof \Illuminate\Http\RedirectResponse) {
            return $permissionCheck;
        }
        // This part is used to check route permission end

        $roles = Role::getAllRecord();
        return view('panel.users.add', compact('roles'));
    }

    public function store(UserRequest $request)
    {
        // This part is used to check route permission start
        $permissionCheck = $this->routePermission('add-user');
        if ($permissionCheck instanceof \Illuminate\Http\RedirectResponse) {
            return $permissionCheck;
        }
        // This part is used to check route permission end

        // dd($request);
        try {
            $data = [
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role_id' => $request->role_id,
            ];

            // dd($data);
            User::create($data);

            session()->flash('alert', [
                'type' => 'success',
                'title' => 'Success!',
                'message' => 'User Created Successfully.'
            ]);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            session()->flash('alert', [
                'type' => 'danger',
                'title' => 'Error!',
                'message' => 'An error occurred: ' . $e->getMessage()
            ]);
        }
        return redirect()->route('user_list');
    }

    public function edit(User $user)
    {
        // This part is used to check route permission start
        $permissionCheck = $this->routePermission('edit-user');
        if ($permissionCheck instanceof \Illuminate\Http\RedirectResponse) {
            return $permissionCheck;
        }
        // This part is used to check route permission end

        $roles = Role::getAllRecord();
        return view('panel.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        // This part is used to check route permission start
        $permissionCheck = $this->routePermission('edit-user');
        if ($permissionCheck instanceof \Illuminate\Http\RedirectResponse) {
            return $permissionCheck;
        }
        // This part is used to check route permission end

        try {
            // Validate the incoming request data
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:users,email,' . $user->id,
                'role_id' => 'required|exists:roles,id',
            ]);

            // Update the user data
            $user->name = $validatedData['name'];
            $user->email = $validatedData['email'];
            $user->role_id = $validatedData['role_id'];

            // Save the changes to the database
            $user->save();

            session()->flash('alert', [
                'type' => 'success',
                'title' => 'Updated!',
                'message' => 'User Updated Successfully.'
            ]);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            session()->flash('alert', [
                'type' => 'danger',
                'title' => 'Error!',
                'message' => 'An error occurred: ' . $e->getMessage()
            ]);
            return redirect()->back();
        }
        // Redirect back with a success message
        return redirect()->route('user_list');
    }


    public function destroy(User $user)
    {
        // This part is used to check route permission start
        $permissionCheck = $this->routePermission('delete-user');
        if ($permissionCheck instanceof \Illuminate\Http\RedirectResponse) {
            return $permissionCheck;
        }
        // This part is used to check route permission end

        $user->delete();
        return redirect()->route('user_list')->with('success', 'User deleted successfully.');
    }
}
