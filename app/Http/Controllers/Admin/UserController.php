<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RestoreUserRequest;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;



class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        abort_if(Gate::denies('user_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        try {
            return view('admin.users.index', ['users' => User::withTrashed()->latest()->paginate(10)]);
        } catch (\Exception $e) {
            abort(404, $e);
        }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        abort_if(Gate::denies('user_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        try {
            return view('admin.users.create', ['roles' => Role::all()]);
        } catch (\Exception $e) {
            abort(404, $e);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreUserRequest $request)
    {
        try {
            $role = Role::findById($request->role);
            $user = User::create([
                'name'      => $request->name,
                'email'     => $request->email,
                'password'  => Hash::make($request->password),
            ])->assignRole($role->name);

            if ($user)
                return redirect()->route("admin.user.index")->with('success', 'Data Create Success!!');

            return redirect()->back()->with('error', 'Something went wrong!!');
        } catch (\Exception $e) {
            abort(404, $e);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function show(User $user)
    {
        abort_if(Gate::denies('user_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        try {
            return view('admin.users.show', ['user' => $user]);
        } catch (\Exception $e) {
            abort(404, $e);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function edit(User $user)
    {
        abort_if(Gate::denies('user_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        try {
            $hasRole = [];
            foreach ($user->getRoleNames() as $role) {
                $hasRole[] = $role;
            }

            return view('admin.users.edit', ['user' => $user, 'roles' => Role::all(), 'hasRole' => $hasRole]);
        } catch (\Exception $e) {
            abort(404, $e);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        try {
            $user->update([
                'name'      => $request->name ?? $user->name,
                'email'     => $request->email ?? $user->email,
            ]);

            if (isset($request->role)) {
                $role = Role::findById($request->role);
                $user->syncRoles([$role->name]);
            }

            if ($user)
                return redirect()->route("admin.user.index")->with('success', 'Data Update Success!!');

            return redirect()->back()->with('error', 'Something went wrong!!');
        } catch (\Exception $e) {
            abort(404, $e);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        abort_if(Gate::denies('user_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        try {
            // prevent Super Admin
            if ($user->id == 1)
                return back()->with('error', 'Something went wrong!!');

            // if ($user->syncRoles([])) {
            //     $user->delete();
            //     return back()->with('success', 'Data Delete Success!!');
            // }

            if ($user->delete())
                return back()->with('success', 'Data Delete Success!!');

            return back()->with('error', 'Something went wrong!!');
        } catch (\Exception $e) {
            abort(404, $e);
        }
    }

    /**
     * Restore the specified resource from storage.
     *
     * @param  $id
     *  @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function restore(RestoreUserRequest $request)
    {
        try {
            $user = User::withTrashed()->find($request->delete_id);
            if ($user->restore())
                return back()->with('success', 'Data Restore Success!!');

            return back()->with('error', 'Something went wrong!!');
        } catch (\Exception $e) {
            abort(404, $e);
        }
    }
}
