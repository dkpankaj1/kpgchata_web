<x-app-layout>
    @section('page-title','Fects')
    @section('page-slug','Show Fect Data')

    <!-- data -->
    <div>
        <div class="tile">

            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Icon</th>
                        <th>Count</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{$fect->id}}</td>
                        <td>{{$fect->title}}</td>
                        <td>{!!$fect->icon!!}</td>
                        <td>{{$fect->count}}</td>
                    </tr>
                </tbody>
            </table>
              <!-- button -->
              <div class="tile-footer">
                    <div class="row">
                        <div class="col-md-8 col-md-offset-3">
                            &nbsp;&nbsp;&nbsp;<a class="btn btn-secondary" href="{{route('admin.fects.index')}}"><i class="fa fa-fw fa-lg fa-times-circle"></i>Back</a>
                        </div>
                    </div>
                </div>
        </div>
    </div>

</x-app-layout>