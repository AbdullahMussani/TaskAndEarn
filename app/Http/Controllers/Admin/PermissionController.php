<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Permission\Models\Role;
use DB;
class PermissionController extends Controller
{
    public function index()
    {
    
        $user = User::find(1);
       
        $user->assignRole('Admin');

       // $permission = Permission::create(['name' => 'browse_users']);
        $roles = Role::with('permissions')->get();
        $permissions = Permission::get();
        return view('admin.roles.roles', get_defined_vars());
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|unique:roles,name',
        ]);
        $role = Role::create(['name' => $request->name]);
        $role->syncPermissions($request->permissions);
        return back()->with('message', 'New role has been created.');
    }

    public function edit($id)
    {

        $role = Role::where('id', $id)->with('permissions')->first();
        $permissions = Permission::get();
        return view('admin.roles.edit_roles', get_defined_vars());
    }

    public function update(Request $request, $id)
    {
        $role = Role::find($id);
        $role->name = $request->name;
        $permissions = $request->permissions;
        if (!empty($permissions)) {
            $permissionNames = Permission::whereIn('id', $permissions)->pluck('name')->toArray();
            $role->syncPermissions($permissionNames);
        } else {
            $role->syncPermissions([]);
        }

        return redirect()->route('admin.role')->with('message', $request->name.' role has been updated.');
    }

}
