<x-app-layout>
    @section('page-title','User')
    @section('page-slug','Show User')

    <!-- data -->
    <div>
        <div class="tile">

            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{$user->id}}</td>
                        <td>{{$user->name}}</td>
                        <td>{{$user->email}}</td>
                        <td>
                            @foreach($user->getRoleNames() as $rolename)
                            <span class="badge badge-info">{{$rolename}}</span>
                            @endforeach
                        </td>
                        <td>
                            @if(is_null($user->deleted_at))
                            <span class="badge badge-success">{{__("Active")}}</span>
                            @else
                            <span class="badge badge-danger">{{__('Deleted')}}</span>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="tile-footer">
                <div class="row">
                    <div class="col-md-8 col-md-offset-3">
                        <a class="btn btn-secondary" href="{{route('admin.user.index')}}"><i class="fa fa-fw fa-lg fa-times-circle"></i>Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>