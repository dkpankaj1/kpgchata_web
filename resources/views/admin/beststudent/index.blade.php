<x-app-layout>
    @section('page-title','Best Student')
    @section('page-slug','Manage Best Student')

    <!-- data -->
    <div>
        <div class="tile">
            <!-- <h3 class="tile-title">Condensed Table</h3> -->
            <div class=" mb-3">
                @can('event_create')
                <a href="{{route('admin.best-student.create')}}" class="btn btn-primary">{{__('Create')}}</a>
                @endcan
            </div>
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Avatar</th>
                        <th>Name</th>
                        <th>Class</th>
                        <th>Description</th>
                        <th>Year</th>
                        <th>Publish</th>
                        @canany(['event_access','event_edit','event_delete'])
                        <th>Action</th>
                        @endcanany
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                    <tr>
                        <td>{{$student->id}}</td>
                        <td>{{$student->id}}</td>
                        <td>{{$student->name}}</td>
                        <td>{{$student->class}}</td>
                        <td>{{$student->description}}</td>
                        <td>{{$student->studentSession->academy_session}}</td>

                        <td>
                            @if(!is_null($student->publish))
                            <span class="badge badge-info">{{App\Utilities\AppHelper::get_time_ago((int)$student->publish)}}</span>
                            @endif
                        </td>

                        @canany(['event_access','event_edit','event_delete'])
                        <td>
                            @can('event_access')
                            <a href="{{route('admin.best-student.show',$student)}}" class="btn btn-sm btn-success"><i class="fa fa-eye" aria-hidden="true"></i></a>
                            @endcan
                            @can('event_edit')
                            <a href="{{route('admin.best-student.edit',$student)}}" class="btn btn-sm btn-info"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                            @endcan
                            @can('event_delete')
                            <form action="{{route('admin.best-student.destroy',$student)}}" method="POST" onsubmit="return confirm('Are You Sure');" style="display: inline-block;">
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
                        {{ $students->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>