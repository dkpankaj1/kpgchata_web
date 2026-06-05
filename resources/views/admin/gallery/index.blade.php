<x-app-layout>
@section('page-title','Gallery')
    @section('page-slug','Manage Gallery')

    <!-- data -->
    <div>
        <div class="tile">
            <!-- <h3 class="tile-title">Condensed Table</h3> -->
            <div class=" mb-3">
                @can('gallery_create')
                <a href="{{route('admin.gallery.create')}}" class="btn btn-primary"><i class="fa fa-fw fa-lg fa-image"></i>{{__('Create Gallery')}}</a>
                @endcan
                @can('gallery_images_create')
                <a href="{{route('admin.gallery-images.create')}}" class="btn btn-primary"> <i class="fa fa-fw fa-lg fa-download"></i>{{__('Upload Image')}}</a>
                @endcan
            </div>
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Images</th>
                        @canany(['gallery_access','gallery_edit','gallery_delete'])
                        <th class="text-right">Action</th>
                        @endcanany
                    </tr>
                </thead>
                <tbody>
                    @foreach($galleryes as $gallery)
                    <tr>
                        <td>{{$gallery->id}}</td>
                        <td>{{$gallery->name}}</td>
                        <td>
                            @foreach($gallery->images as $image)
                            <img src="{{$image->getFirstMediaUrl('image-gallery','thumb_small')}}" class="img-thumbnail" alt="">
                            @endforeach
                        </td>

                        @canany(['gallery_access','gallery_edit','gallery_delete'])
                        <td class="text-right">
                            @can('gallery_access')
                            <a href="{{route('admin.gallery.show',$gallery)}}" class="btn btn-sm btn-success"><i class="fa fa-eye" aria-hidden="true"></i></a>
                            @endcan
                            @can('gallery_edit')
                            <a href="{{route('admin.gallery.edit',$gallery)}}" class="btn btn-sm btn-info"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                            @endcan
                            @can('gallery_delete')
                            <form action="{{route('admin.gallery.destroy',$gallery)}}" method="POST" onsubmit="return confirm('Are You Sure');" style="display: inline-block;">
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