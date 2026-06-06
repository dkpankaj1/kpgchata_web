<x-app-layout>
    @section('page-title', 'Image Slider')
    @section('page-slug', 'Create Image Slider')

    <div class="tile">
        <div class="tile-body">

            <form class="form-horizontal" method="POST" action="{{ route('admin.image-slider.store') }}"
                enctype="multipart/form-data">
                @csrf

                <!-- images -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Image</label>
                    <div class="col-md-8">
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
                        <input type="text" name="caption" class="form-control" value="{{ old('caption') }}">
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
                                <input class="form-check-input" type="checkbox" name="publish">Publish
                            </label>
                        </div>
                    </div>
                </div>


                <!-- button -->
                <div class="tile-footer">
                    <div class="row">
                        <div class="col-md-8 col-md-offset-3">
                            <button type="submit" class="btn btn-primary" type="button"><i
                                    class="fa fa-fw fa-lg fa-check-circle"></i>Create</button>
                            &nbsp;&nbsp;&nbsp;<a class="btn btn-secondary"
                                href="{{ route('admin.image-slider.index') }}"><i
                                    class="fa fa-fw fa-lg fa-times-circle"></i>Cancel</a>
                        </div>
                    </div>
                </div>

            </form>

        </div>

    </div>
    @section('page-script')

        <script>
            tinymce.init({
                apiKey: "k67g9rdzjrf5un0814ci2f1c79u45yofucwc0lj3n58eh58s",
                selector: 'textarea',
                plugins: 'anchor autolink charmap codesample emoticons link lists searchreplace table visualblocks wordcount',
                toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
            });
        </script>
    @endsection

</x-app-layout>
