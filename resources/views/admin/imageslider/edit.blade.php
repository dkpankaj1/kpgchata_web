<x-app-layout>
    @section('page-title','Image Slider')
    @section('page-slug','Edit Image Slider')

    <div class="tile">
        <div class="tile-body">

            <form class="form-horizontal" method="POST" action="{{route('admin.image-slider.update',$imageSlider)}}">
                @csrf
                @method('put')

                <!-- images -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Image</label>
                    <div class="col-md-8">
                        <a href="{{route('admin.media.download',$imageSlider->getFirstMedia('image-slider'))}}" target="_blank">{{$imageSlider->getFirstMedia('image-slider')['name']}}</a>
                    </div>
                </div>


                <!-- caption -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Caption</label>
                    <div class="col-md-8">
                        <textarea name="caption" class="form-control" cols="30" rows="10">{{old('caption',$imageSlider->caption)}}</textarea>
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
                                <input class="form-check-input" type="checkbox" {{!is_null($imageSlider->publish) ? "checked":" "}} name="publish">Publish
                            </label>
                        </div>
                    </div>
                </div>


                <!-- button -->
                <div class="tile-footer">
                    <div class="row">
                        <div class="col-md-8 col-md-offset-3">
                            <button type="submit" class="btn btn-primary" type="button"><i class="fa fa-fw fa-lg fa-check-circle"></i>Update</button>
                            &nbsp;&nbsp;&nbsp;<a class="btn btn-secondary" href="{{route('admin.image-slider.index')}}"><i class="fa fa-fw fa-lg fa-times-circle"></i>Cancel</a>
                        </div>
                    </div>
                </div>

            </form>

        </div>

    </div>
    @section('page-script')
    <script src="https://cdn.tiny.cloud/1/k67g9rdzjrf5un0814ci2f1c79u45yofucwc0lj3n58eh58s/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: 'textarea',
            plugins: 'anchor autolink charmap codesample emoticons link lists searchreplace table visualblocks wordcount',
            toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
        });
    </script>
    @endsection

</x-app-layout>