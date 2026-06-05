<x-app-layout>
    @section('page-title','Fects')
    @section('page-slug','Manage Fect Data')

    <!-- data -->
    <div>
        <div class="tile">
            <!-- <h3 class="tile-title">Condensed Table</h3> -->
            <div class=" mb-3">
                @can('fact_create')
                <a href="{{route('admin.fects.create')}}" class="btn btn-primary">{{__('Create')}}</a>
                @endcan
            </div>
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Icon</th>
                        <th>Count</th>
                        @canany(['fact_access','fact_edit','fact_delete'])
                        <th>Action</th>
                        @endcanany
                    </tr>
                </thead>
                <tbody>
                    @foreach($fects as $fect)
                    <tr>
                        <td>{{$fect->id}}</td>
                        <td>{{$fect->title}}</td>
                        <td>{!!$fect->icon!!}</td>
                        <td>{{$fect->count}}</td>
               
                        @canany(['fect_access','fect_edit','fect_delete'])
                        <td>
                            @can('fect_access')
                            <a href="{{route('admin.fects.show',$fect)}}" class="btn btn-sm btn-success"><i class="fa fa-eye" aria-hidden="true"></i></a>
                            @endcan
                            @can('fect_edit')
                            <a href="{{route('admin.fects.edit',$fect)}}" class="btn btn-sm btn-info"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                            @endcan
                            @can('fect_delete')
                            <form action="{{route('admin.fects.destroy',$fect)}}" method="POST" onsubmit="return confirm('Are You Sure');" style="display: inline-block;">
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