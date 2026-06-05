<x-app-layout>
    @section('page-title','Gallery Images')
    @section('page-slug','Show Gallery Images')

    <div class="tile">

        <div class="tile-body">

            <form class="form-horizontal" method="POST" action="{{route('admin.gallery-images.update')}}" enctype="multipart/form-data">
                @csrf
                @method("put")

                <!-- gallery -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Gallery</label>
                    <div class="col-md-8">
                        <select name="gallery_id" class="form-control @error('gallery_id') is-invalid @enderror">
                            <option value="">-- Select gallery --</option>
                            @foreach($galleries as $gallery)
                            <option value="{{$gallery->id}}" {{old('gallery_id',$image->id) == $gallery->id ?"selected":"" }}>{{$gallery->name}}</option>
                            @endforeach
                        </select>
                        @error('gallery_id')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- images -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Image</label>
                    <div class="col-md-8">
                        <input class="form-control @error('images') is-invalid @enderror" type="file" name="images" accept="image/png, image/gif, image/jpeg">
                        <div class="mt-2">
                            <a href="{{route('admin.media.download',$image->getFirstMedia('image-gallery'))}}" target="_blank">{{$notice->getFirstMedia('notice')['name']}}</a>
                        </div>
                        @error('images')
                        <span class="invalid-feedback " role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>


                <!-- button -->
                <div class="tile-footer">
                    <div class="row">
                        <div class="col-md-8 col-md-offset-3">
                            <button type="submit" class="btn btn-primary" type="button"><i class="fa fa-fw fa-lg fa-check-circle"></i>Upload</button>
                            &nbsp;&nbsp;&nbsp;<a class="btn btn-secondary" href="{{route('admin.gallery.index')}}"><i class="fa fa-fw fa-lg fa-times-circle"></i>Back To Gallery</a>
                        </div>
                    </div>
                </div>

            </form>

        </div>

    </div>

</x-app-layout>