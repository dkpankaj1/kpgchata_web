<x-app-layout>
    @section('page-title','Prospectus')
    @section('page-slug','Manage Prospectus')

    <!-- data -->
    <div>
        <div class="tile">
            <!-- <h3 class="tile-title">Condensed Table</h3> -->
            <div class=" mb-3">
                @can('prospectus_create')
                <a href="{{route('admin.prospectus.create')}}" class="btn btn-primary">{{__('Create')}}</a>
                @endcan
            </div>
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>title</th>
                        <th>description</th>
                        @canany(['prospectus_access','prospectus_edit','prospectus_delete'])
                        <th>Action</th>
                        @endcanany
                    </tr>
                </thead>
                <tbody>
                    @foreach($prospectuses as $prospectus)
                    <tr>
                        <td>{{$prospectus->id}}</td>
                        <td>{{$prospectus->title}}</td>
                        <td>{!! $prospectus->description !!}</td>
                        @canany(['prospectus_access','prospectus_edit','prospectus_delete'])
                        <td>
                            @can('prospectus_access')
                            <a href="{{route('admin.prospectus.show',$prospectus)}}" class="btn btn-sm btn-success"><i class="fa fa-eye" aria-hidden="true"></i></a>
                            @endcan
                            @can('prospectus_edit')
                            <a href="{{route('admin.prospectus.edit',$prospectus)}}" class="btn btn-sm btn-info"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                            @endcan
                            @can('prospectus_delete')
                            <form action="{{route('admin.prospectus.destroy',$prospectus)}}" method="POST" onsubmit="return confirm('Are You Sure');" style="display: inline-block;">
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
                        {{ $prospectuses->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>