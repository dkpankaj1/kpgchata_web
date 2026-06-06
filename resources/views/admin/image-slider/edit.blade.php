<x-app-layout>
    @section('page-title', 'Image Slider')
    @section('page-slug', 'Edit Image Slider')

    <div class="tile">
        <div class="tile-body">

            <form class="form-horizontal" method="POST" action="{{ route('admin.image-slider.update', $imageSlider) }}"
                enctype="multipart/form-data">
                @csrf
                @method('put')

                <!-- images -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Image</label>
                    <div class="col-md-8 ">
                        <div class="mb-1 border border-1 text-center">
                            <img src="{{ asset($imageSlider->image) }}" class="img-thumbnail" style="max-height:150px;"
                                alt="">
                        </div>
                        <input class="form-control" type="file" name="images"
                            accept="image/png, image/gif, image/jpeg">
                        <small>Allowed( width:966, height:425)</small>
                        @error('images')
                            <span class="invalid-feedback d-block" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>


                <!-- caption -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Caption</label>
                    <div class="col-md-8">
                        <input type="text" name="caption" class="form-control"
                            value="{{ old('caption', $imageSlider->caption) }}">
                        @error('caption')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <!-- publish -->
                <div class="form-group row">
                    <div class="col-md-8 col-md-offset-3">
                        <div class="form-check">
                            <label class="form-check-label">
                                <input class="form-check-input" type="checkbox"
                                    {{ $imageSlider->is_publish ? 'checked' : ' ' }} name="publish">Publish
                            </label>
                        </div>
                    </div>
                </div>


                <!-- button -->
                <div class="tile-footer">
                    <div class="row">
                        <div class="col-md-8 col-md-offset-3">
                            <button type="submit" class="btn btn-primary" type="button"><i
                                    class="fa fa-fw fa-lg fa-check-circle"></i>Update</button>
                            &nbsp;&nbsp;&nbsp;<a class="btn btn-secondary"
                                href="{{ route('admin.image-slider.index') }}"><i
                                    class="fa fa-fw fa-lg fa-times-circle"></i>Cancel</a>
                        </div>
                    </div>
                </div>

            </form>

        </div>

    </div>

</x-app-layout>
