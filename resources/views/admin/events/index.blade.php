<x-app-layout>
    @section('page-title','Event Manager')
    @section('page-slug','Manage Events Board')

    <!-- data -->
    <div>
        <div class="tile">
            <!-- <h3 class="tile-title">Condensed Table</h3> -->
            <div class=" mb-3">
                @can('event_create')
                <a href="{{route('admin.event.create')}}" class="btn btn-primary">{{__('Create')}}</a>
                @endcan
            </div>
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
                        @canany(['event_access','event_edit','event_delete'])
                        <th>Action</th>
                        @endcanany
                    </tr>
                </thead>
                <tbody>
                    @foreach($events as $event)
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
                        @if(is_null($event->deleted_at))

                        @canany(['event_access','event_edit','event_delete'])
                        <td>
                            @can('event_access')
                            <a href="{{route('admin.event.show',$event)}}" class="btn btn-sm btn-success"><i class="fa fa-eye" aria-hidden="true"></i></a>
                            @endcan
                            @can('event_edit')
                            <a href="{{route('admin.event.edit',$event)}}" class="btn btn-sm btn-info"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                            @endcan
                            @can('event_delete')
                            <form action="{{route('admin.event.destroy',$event)}}" method="POST" onsubmit="return confirm('Are You Sure');" style="display: inline-block;">
                                <input type="hidden" name="_method" value="DELETE">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fa fa-trash-o" aria-hidden="true"></i>
                                </button>
                            </form>
                            @endcan
                        </td>
                        @endcanany
                        @else
                        <td>
                            @can('event_restore')
                            <form action="{{route('admin.event.restore')}}" method="POST" onsubmit="return confirm('Are You Sure');" style="display: inline-block;">
                                @csrf
                                @method('put')
                                <input type="hidden" name="delete_id" value="{{$event->id}}">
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
            <!-- button -->
            <div class="tile-footer">
                <div class="row">
                    <div class="col-md-8 col-md-offset-3">
                        {{ $events->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>