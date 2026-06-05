<x-app-layout>
    @section('page-title','Roles')
    @section('page-slug','Manage Roles')

    <!-- data -->
    <div>
        <div class="tile">
            <!-- <h3 class="tile-title">Condensed Table</h3> -->
            <div class=" mb-3">
                @can('role_create')
                <a href="{{route('admin.roles.create')}}" class="btn btn-primary">{{__('Create')}}</a>
                @endcan
            </div>
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Role</th>
                        <th>Permission</th>
                        <th>Users</th>
                        @canany(['role_access','role_edit','role_delete'])
                        <th>Action</th>
                        @endcanany
                    </tr>
                </thead>
                <tbody>
                    @foreach($roles as $role)
                    <tr>
                        <td>{{$role->id}}</td>
                        <td>{{$role->name}}</td>
                        <td>
                            @if($role->name == "Super Admin")
                            <span class="badge badge-success"> {{__('All')}}</span>
                            @else
                            @foreach($role->getPermissionNames() as $permission)
                            <span class="badge badge-info">{{$permission}}</span>
                            @endforeach
                            @endif
                        </td>
                        <td>{{ App\Models\User::role($role->name)->count()}}</td>
                        @canany(['role_access','role_edit','role_delete'])
                        <td>
                            @can('role_access')
                            <a href="{{route('admin.roles.show',$role)}}" class="btn btn-sm btn-success"><i class="fa fa-eye" aria-hidden="true"></i></a>
                            @endcan
                            @can('role_edit')
                            <a href="{{route('admin.roles.edit',$role)}}" class="btn btn-sm btn-info"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                            @endcan
                            @can('role_delete')
                            <form action="{{route('admin.roles.destroy',$role)}}" method="POST" onsubmit="return confirm('Are You Sure');" style="display: inline-block;">
                                <input type="hidden" name="_method" value="DELETE">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fa fa-trash-o" aria-hidden="true"></i>
                                </button>
                            </form>
                            @endcan
                        </td>
                        @endcanany
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</x-app-layout>