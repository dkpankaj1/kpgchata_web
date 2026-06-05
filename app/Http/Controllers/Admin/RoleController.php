<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        try {
            abort_if(Gate::denies('role_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
            return view('admin.roles.index', ['roles' => Role::latest()->paginate(10)]);
        } catch (\Exception $e) {
             return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        abort_if(Gate::denies('role_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            return view('admin.roles.create', ['permissions' => Permission::all()]);
        } catch (\Exception $e) {
             return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreRoleRequest $request)
    {
        // prepare data
        $data = ['name' => $request->name];
        try {
            if ($role = Role::create($data)) {
                $role->syncPermissions($request->permissions);

                return redirect()->route("admin.roles.index")->with('success', 'Data Create Success!!');
            }
            return back()->with('error', 'Something went wrong!!');
        } catch (\Exception $e) {
             return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \Spatie\Permission\Models\Role  $role
     * @return \Illuminate\Http\Response
     */
    public function show(Role $role)
    {
        abort_if(Gate::denies('role_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            // $hasPermission = [];
            // foreach ($role->permissions as $permission)
            //     $hasPermission[] = $permission->name;

            return view('admin.roles.show', ['role' => $role]);
        } catch (\Exception $e) {
             return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \Spatie\Permission\Models\Role  $role
     * @return \Illuminate\Http\Response
     */
    public function edit(Role $role)
    {
        abort_if(Gate::denies('role_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            $hasPermission = [];
            foreach ($role->permissions as $permission)
                $hasPermission[] = $permission->id;

            return view('admin.roles.edit', ['permissions' => Permission::all(), 'role' => $role, 'hasPermission' =>  $hasPermission]);
        } catch (\Exception $e) {
             return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Spatie\Permission\Models\Role  $role
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateRoleRequest $request, Role $role)
    {
        $data = ['name' => $request->name ?? $role->name];
        try {
            if ($role->update($data)) {
                $role->syncPermissions($request->permissions);

                return redirect()->route("admin.roles.index")->with('success', 'Data Update Success!!');
            }
            return back()->with('error', 'Something went wrong!!');
        } catch (\Exception $e) {
             return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \Spatie\Permission\Models\Role  $role
     * @return \Illuminate\Http\Response
     */
    public function destroy(Role $role)
    {
        abort_if(Gate::denies('role_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        try {
            // prevent Super Admin Role
            if ($role->name == "Super Admin")
                return back()->with('error', 'Something went wrong!!');

            // prevent Admin Role
            if ($role->name == "Admin")
                return back()->with('error', 'Something went wrong!!');

            // prevent User Role
            if ($role->name == "User")
                return back()->with('error', 'Something went wrong!!');

            if ($role->syncPermissions([])) {

                $all_users_with_their_roles =  User::role($role->name)->get();

                foreach ($all_users_with_their_roles as $user) {
                    $user->syncRoles(['User']);
                }


                $role->delete();
                return back()->with('success', 'Data Delete Success!!');
            }

            return back()->with('error', 'Something went wrong!!');
        } catch (\Exception $e) {
             return view('admin.error.error', ['error' => $e->getMessage()]);
        }
    }
}
