<x-app-layout>
    @section('page-title','Setting')
    @section('page-slug','General Setting')

    <!-- data -->
    <div>
        <div class="tile">
            <!-- <h3 class="tile-title">Condensed Table</h3> -->
            <div class=" mb-3">
                @can('general_setting_create')
                <a href="{{route('admin.general-setting.create')}}" class="btn btn-primary">{{__('Create')}}</a>
                @endcan
            </div>
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>name</th>
                        @canany(['general_setting_edit','general_setting_delete'])
                        <th>Action</th>
                        @endcanany
                    </tr>
                </thead>
                <tbody>
                    @foreach($settings as $setting)
                    <tr>
                        <td>{{$setting->id}}</td>
                        <td>{{$setting->name}}</td>                        
                        @canany(['general_setting_edit','general_setting_delete'])
                        <td>
                            @can('general_setting_edit')
                            <a href="{{route('admin.general-setting.edit',$setting)}}" class="btn btn-sm btn-info"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                            @endcan
                            @can('general_setting_delete')
                            <form action="{{route('admin.general-setting.destroy',$setting)}}" method="POST" onsubmit="return confirm('Are You Sure');" style="display: inline-block;">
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