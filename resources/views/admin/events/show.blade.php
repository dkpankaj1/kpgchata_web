<x-app-layout>
    @section('page-title','Event Manager')
    @section('page-slug','Show Events Board')

    <!-- data -->
    <div>
        <div class="tile">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Place</th>
                        <th>Date</th>
                        <th>Create</th>
                        <th>Publish</th>
                        <th>Status</th>

                    </tr>
                </thead>
                <tbody>

                    <tr>
                        <td>{{$event->id}}</td>
                        <td>{{ Illuminate\Support\Str::limit($event->title,40)}}</td>
                        <td>{{ Illuminate\Support\Str::limit($event->event_place,20)}}</td>
                        <td>{{$event->event_date}}</td>
                        <td>{{$event->created_at->diffForHumans()}}</td>
                        <td>
                            @if(!is_null($event->publish))
                            <span class="badge badge-info">{{App\Utilities\AppHelper::get_time_ago((int)$event->publish)}}</span>
                            @endif
                        </td>
                        <td>
                            @if(is_null($event->deleted_at))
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
                            &nbsp;&nbsp;&nbsp;<a class="btn btn-secondary" href="{{route('admin.event.index')}}"><i class="fa fa-fw fa-lg fa-times-circle"></i>Back</a>
                        </div>
                    </div>
                </div>

        </div>
    </div>

</x-app-layout>