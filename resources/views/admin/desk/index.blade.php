<x-app-layout>
    @section('page-title','Desk')
    @section('page-slug','Manage Desk')

    <!-- data -->
    <div>
        <div class="tile">
            <!-- <h3 class="tile-title">Condensed Table</h3> -->
            <div class=" mb-3">
                @can('desk_create')
                <a href="{{route('admin.desk.create')}}" class="btn btn-primary">{{__('Create')}}</a>
                @endcan
            </div>
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Label</th>
                        <th>Persion Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        @canany(['desk_access','desk_edit','desk_delete'])
                        <th>Action</th>
                        @endcanany
                    </tr>
                </thead>
                <tbody>
                    @foreach($desks as $desk)
                    <tr>
                        <td>{{$desk->id}}</td>
                        <td>{{$desk->desk}}</td>
                        <td>{{$desk->name}}</td>
                        <td>{{$desk->email}}</td>
                        <td>{{$desk->phone}}</td>

                        @canany(['desk_edit','desk_delete'])
                        <td>
                            @can('desk_edit')
                            <a href="{{route('admin.desk.edit',$desk)}}" class="btn btn-sm btn-info"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                            @endcan
                            @can('desk_delete')
                            <form action="{{route('admin.desk.destroy',$desk)}}" method="POST" onsubmit="return confirm('Are You Sure');" style="display: inline-block;">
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