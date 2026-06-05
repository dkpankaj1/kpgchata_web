<x-app-layout>
    @section('page-title','Best Student')
    @section('page-slug','Sho Best Student')

    <!-- data -->
    <div>
        <div class="tile">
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
                    </tr>
                </thead>
                <tbody>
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
                    </tr>
                </tbody>
            </table>
            <!-- button -->
            <!-- button -->
            <div class="tile-footer">
                <div class="row">
                    <div class="col-md-8 col-md-offset-3">
                        &nbsp;&nbsp;&nbsp;<a class="btn btn-secondary" href="{{route('admin.best-student.index')}}"><i class="fa fa-fw fa-lg fa-times-circle"></i>Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>