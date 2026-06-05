<x-app-layout>
    @section('page-title',$title)
    @section('page-slug',$slug)

    <div class="tile">
        <div class="tile-body">

            <form class="form-horizontal" method="POST" action="{{route($route)}}" onsubmit="return confirm('Are You Sure');" enctype="multipart/form-data">
                @csrf
                @method('put')

                <!-- body -->
                <div class="form-group row">

                    <div class="col-md-12">
                        <textarea name="_value" class="form-control" cols="30" rows="10">{{old('value',$key->_value)}}</textarea>
                        @error('value')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                @if($media)
                <!-- media -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Media</label>
                    <div class="col-md-8">
                        <input class="form-control" type="file" name="media" >
                        @if(!is_null($key->getFirstMedia('media')))
                        <div class="mt-2">
                            <a href="{{route('admin.media.download',$key->getFirstMedia('media'))}}" target="_blank">{{$key->getFirstMedia('media')['name']}}</a>
                        </div>
                        @endif
                        @error('media')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>
                @endif

                <!-- button -->
                <div class="tile-footer">
                    <div class="row">
                        <div class="col-md-8 col-md-offset-3">
                            <button type="submit" class="btn btn-primary" type="button"><i class="fa fa-fw fa-lg fa-check-circle"></i>Update</button>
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