<x-app-layout>
    @section('page-title','About')
    @section('page-slug','About Us')

    <div class="tile">
        <div class="tile-body">

            <form class="form-horizontal" method="POST" action="{{route('admin.about-us.edit')}}" onsubmit="return confirm('Are You Sure');" enctype="multipart/form-data">
                @csrf
                @method('put')

                <!-- hading -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Heading</label>
                    <div class="col-md-8">
                        <input class="form-control @error('heading') is-invalid @enderror" type="text" name="heading" placeholder="Heading" value="{{old('heading',$aboutus->heading)}}">
                        @error('heading')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- sub hading -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Sub-Heading</label>
                    <div class="col-md-8">
                        <input class="form-control @error('subheading') is-invalid @enderror" type="text" name="subheading" placeholder="Sub-Heading" value="{{old('subheading',$aboutus->subheading)}}">
                        @error('subheading')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- body -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Body</label>
                    <div class="col-md-8">
                        <textarea name="body" class="form-control" cols="30" rows="10">{{old('body',$aboutus->body)}}</textarea>
                        @error('body')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- image -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Side Image</label>
                    <div class="col-md-8">
                        <input class="form-control" type="file" name="sideimage" accept="image/png, image/gif, image/jpeg">
                        @if(!is_null($aboutus->getFirstMedia('side-image')))
                        <div class="mt-2">
                            <a href="{{route('admin.media.download',$aboutus->getFirstMedia('side-image'))}}" target="_blank">{{$aboutus->getFirstMedia('side-image')['name']}}</a>
                        </div>
                        @endif
                        @error('sideimage')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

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