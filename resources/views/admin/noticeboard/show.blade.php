<x-app-layout>
    @section('page-title','Notice Board')
    @section('page-slug','Show Notice Board')

    <!-- data -->
    <div>
        <div class="tile">
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>PDF</th>
                        <th>Create At</th>
                        <th>Publish</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{$notice->id}}</td>
                        <td>{{$notice->title}}</td>
                        <td>{!! $notice->body !!}</td>
                        <td>
                            <a href="{{asset('core/public/'.$notice->pdf)}}" target="_blank">{{$notice->pdf}}</a>
                        </td>
                        <td>{{$notice->created_at->diffForHumans()}}</td>
                        <td>
                            @if(!is_null($notice->publish))
                            <span class="badge badge-info">{{App\Utilities\AppHelper::get_time_ago((int)$notice->publish)}}</span>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="tile-footer">
            <div class="row">
               <div class="col-md-8 col-md-offset-3">
                  <a class="btn btn-secondary" href="{{route('admin.notice.index')}}"><i class="fa fa-fw fa-lg fa-times-circle"></i>Back</a>
               </div>
            </div>
         </div>
        </div>
    </div>

</x-app-layout>