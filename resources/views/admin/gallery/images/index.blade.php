<x-app-layout>
    @section('page-title','Gallery Images')
    @section('page-slug','Manage Gallery Images')

    <!-- data -->
    <div>
        <div class="tile">
            <!-- <h3 class="tile-title">Condensed Table</h3> -->
            <div class=" mb-3">
                @can('gallery_images_create')
                <a href="{{route('admin.gallery-images.create')}}" class="btn btn-primary">{{__('Upload')}}</a>
                @endcan
            </div>
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Images</th>
                        <th>Gallery</th>
                        @canany(['gallery_images_access','gallery_images_edit','gallery_images_delete'])
                        <th class="text-right">Action</th>
                        @endcanany
                    </tr>
                </thead>
                <tbody>
                    @foreach($images as $image)
                    <tr>
                        <td>{{$image->id}}</td>
                        <td><img src="{{$image->getFirstMediaUrl('image-gallery','thumb_small')}}" class="img-thumbnail" alt=""></td>
                        <td>{{$image->gallery->name}}</td>

                        @canany(['gallery_images_access','gallery_images_edit','gallery_images_delete'])
                        <td class="text-right">
                            @can('gallery_images_access')
                            <a href="{{route('admin.gallery-images.show',$image)}}" class="btn btn-sm btn-success"><i class="fa fa-eye" aria-hidden="true"></i></a>
                            @endcan
                            @can('gallery_images_edit')
                            <a href="{{route('admin.gallery-images.edit',$image)}}" class="btn btn-sm btn-info"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
                            @endcan
                            @can('gallery_images_delete')
                            <form action="{{route('admin.gallery-images.destroy',$image)}}" method="POST" onsubmit="return confirm('Are You Sure');" style="display: inline-block;">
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