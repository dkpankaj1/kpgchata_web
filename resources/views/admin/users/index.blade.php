<x-app-layout>
    @section('page-title','Users')
    @section('page-slug','Manage User')

    <!-- data -->
    <div>
        <div class="tile">
            <!-- <h3 class="tile-title">Condensed Table</h3> -->
            <div class=" mb-3">
                @can('user_create')
                <a href="{{route('admin.user.create')}}" class="btn btn-primary">{{__('Create')}}</a>
                @endcan
            </div>
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        @canany(['user_access','user_edit','user_delete'])
                        <th>Action</th>
                        @endcanany
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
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

                        @if(is_null($user->deleted_at))

                        @canany(['user_access','user_edit','user_delete'])
                        <td>
                            @can('user_access')
                            <a href="{{route('admin.user.show',$user)}}" title="Show" class="btn btn-sm btn-success"><i class="fa fa-eye" aria-hidden="true"></i></a>
                            @endcan

                            @can('user_edit')
                            <a href="{{route('admin.user.edit',$user)}}" title="Edit" class="btn btn-sm btn-info"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                            @endcan

                            @can('user_delete')
                            <form action="{{route('admin.user.destroy',$user->id)}}" method="POST" onsubmit="return confirm('Are You Sure');" style="display: inline-block;">
                                <input type="hidden" name="_method" value="DELETE">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fa fa-trash-o" title="Delete" aria-hidden="true"></i>
                                </button>
                            </form>
                            @endcan

                        </td>
                        @endcanany

                        @else

                        <td>
                            @can('user_restore')
                            <form action="{{route('admin.user.restore')}}" method="POST" onsubmit="return confirm('Are You Sure');" style="display: inline-block;">
                                @csrf
                                @method('put')
                                <input type="hidden" name="delete_id" value="{{$user->id}}">
                                <button type="submit" class="btn btn-sm btn-info">
                                    <i class="fa fa-retweet" title="Restore" aria-hidden="true"></i>
                                </button>
                            </form>
                            @endcan
                        </td>


                        @endif

                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @section('page-script')

    <!-- show error notification -->
    @error('name')
    <script>
        $.notify({
            title: "Error : ",
            message: "{{ $message }}",
            icon: 'fa fa-times'
        }, {
            type: "danger",
            placement: {
                from: "top",
                align: "right"
            },
        });
    </script>
    @enderror


    @endsection

</x-app-layout>