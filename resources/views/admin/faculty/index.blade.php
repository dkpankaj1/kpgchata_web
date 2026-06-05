<x-app-layout>
    @section('page-title','Faculty')
    @section('page-slug','Manage Faculty')

    <!-- data -->
    <div>
        <div class="tile">
            <!-- <h3 class="tile-title">Condensed Table</h3> -->
            <div class=" mb-3">
                @can('faculty_create')
                <a href="{{route('admin.faculty.create')}}" class="btn btn-primary">{{__('Create')}}</a>
                @endcan
            </div>
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>profile</th>
                        <th>name</th>
                        @canany(['faculty_access','faculty_edit','faculty_delete'])
                        <th>Action</th>
                        @endcanany
                    </tr>
                </thead>
                <tbody>
                    @foreach($facultys as $faculty)
                    <tr>
                        <td>{{$faculty->id}}</td>
                        <td>
                            @if(!is_null($faculty->getFirstMedia('profile')))
                            <img id="output" src="{{$faculty->getFirstMediaUrl('profile','preview')}}" alt="profile" width="50" height="50" class="img-fluid"/>
                            @endif
                        </td>
                        <td>{{$faculty->name}}</td>
                        @canany(['faculty_access','faculty_edit','faculty_delete'])
                        <td>
                            @can('faculty_access')
                            <a href="{{route('admin.faculty.show',$faculty)}}" class="btn btn-sm btn-success"><i class="fa fa-eye" aria-hidden="true"></i></a>
                            @endcan
                            @can('faculty_edit')
                            <a href="{{route('admin.faculty.edit',$faculty)}}" class="btn btn-sm btn-info"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                            @endcan
                            @can('faculty_delete')
                            <form action="{{route('admin.faculty.destroy',$faculty)}}" method="POST" onsubmit="return confirm('Are You Sure');" style="display: inline-block;">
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
            <!-- button -->
            <div class="tile-footer">
                <div class="row">
                    <div class="col-md-8 col-md-offset-3">
                        {{ $facultys->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>