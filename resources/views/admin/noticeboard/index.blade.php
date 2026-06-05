<x-app-layout>
    @section('page-title','Notice Board')
    @section('page-slug','Manage Notice Board')

    <!-- data -->
    <div>
        <div class="tile">
            <!-- <h3 class="tile-title">Condensed Table</h3> -->
            <div class=" mb-3">
                @can('notice_board_create')
                <a href="{{route('admin.notice.create')}}" class="btn btn-primary">{{__('Create')}}</a>
                @endcan
            </div>
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Create At</th>
                        <th>Publish</th>
                        <th>Status</th>
                        @canany(['notice_board_access','notice_board_edit','notice_board_delete'])
                        <th>Action</th>
                        @endcanany
                    </tr>
                </thead>
                <tbody>
                    @foreach($notices as $notice)
                    <tr>
                        <td>{{$notice->id}}</td>
                        <td>{{$notice->title}}</td>
                        <td>{{$notice->created_at->diffForHumans()}}</td>
                        <td>
                            @if(!is_null($notice->publish))
                            <span class="badge badge-info">{{App\Utilities\AppHelper::get_time_ago((int)$notice->publish)}}</span>
                            @endif
                        </td>
                        <td>
                            @if(is_null($notice->deleted_at))
                            <span class="badge badge-success">{{__("Active")}}</span>
                            @else
                            <span class="badge badge-danger">{{__('Deleted')}}</span>
                            @endif
                        </td>
                        @if(is_null($notice->deleted_at))

                        @canany(['notice_board_access','notice_board_edit','notice_board_delete'])
                        <td>
                            @can('notice_board_access')
                            <a href="{{route('admin.notice.show',$notice)}}" class="btn btn-sm btn-success"><i class="fa fa-eye" aria-hidden="true"></i></a>
                            @endcan
                            @can('notice_board_edit')
                            <a href="{{route('admin.notice.edit',$notice)}}" class="btn btn-sm btn-info"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                            @endcan
                            @can('notice_board_delete')
                            <form action="{{route('admin.notice.destroy',$notice)}}" method="POST" onsubmit="return confirm('Are You Sure');" style="display: inline-block;">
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
                            @can('notice_board_restore')
                            <form action="{{route('admin.notice.restore')}}" method="POST" onsubmit="return confirm('Are You Sure');" style="display: inline-block;">
                                @csrf
                                @method('put')
                                <input type="hidden" name="delete_id" value="{{$notice->id}}">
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
                        {{ $notices->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>