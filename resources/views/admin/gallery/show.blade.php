<x-app-layout>
    @section('page-title','Gallery')
    @section('page-slug','Show Gallery')

    <!-- data -->
    <div>
        <div class="tile">
            <h3 class="tile-title">{{$gallery->name}}</h3>
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>images</th>
                        @canany(['gallery_images_access','gallery_images_edit','gallery_images_delete'])
                        <th class="text-right">Action</th>
                        @endcanany
                    </tr>
                </thead>
                <tbody>
                    @foreach($gallery->images as $image)

                    <tr>
                        <td>{{$image->id}}</td>
                        <td>
                            <img src="{{$image->getFirstMediaUrl('image-gallery','thumb_small')}}" class="img-thumbnail" alt="">
                        </td>

                        @canany(['gallery_images_access','gallery_images_delete'])
                        <td  class="text-right">
                            @can('gallery_images_access')
                            <a href="{{route('admin.gallery.show',$gallery)}}" class="btn btn-sm btn-success"><i class="fa fa-eye" aria-hidden="true"></i></a>
                            @endcan
                            @can('gallery_images_edit')
                            <a href="{{route('admin.gallery.edit',$gallery)}}" class="btn btn-sm btn-info"><i class="fa fa-pencil-square-o" aria-hidden="true"></i></a>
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
            <!-- button -->
            <div class="tile-footer">
                <div class="row">
                    <div class="col-md-8 col-md-offset-3">
                        &nbsp;&nbsp;&nbsp;<a class="btn btn-secondary" href="{{route('admin.gallery.index')}}"><i class="fa fa-fw fa-lg fa-times-circle"></i>Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>