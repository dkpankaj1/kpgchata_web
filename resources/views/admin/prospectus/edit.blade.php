<x-app-layout>
@section('page-title','Prospectus')
    @section('page-slug','Create Prospectus')

    <div class="tile">
        <div class="tile-body">

            <form class="form-horizontal" method="POST" action="{{route('admin.prospectus.update',$prospectus)}}" enctype="multipart/form-data">
                @csrf
                @method('put')

                <!--title -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Title</label>
                    <div class="col-md-8">
                        <input class="form-control @error('title') is-invalid @enderror @error('slug') is-invalid @enderror" type="text" name="title" placeholder="Enter Title" value="{{old('title',$prospectus->title)}}">
                        @error('title')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                        @error('slug')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>


                <!-- description -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Description</label>
                    <div class="col-md-8">
                        <textarea name="description" class="form-control" cols="30" rows="10">{{old('description',$prospectus->description)}}</textarea>
                        @error('description')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- profile -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Attechment</label>
                    <div class="col-md-8">
                        <input class="form-control" type="file" name="pdf">
                        @if(!is_null($prospectus->getFirstMedia('pdf')))
                        <div class="mt-2">
                            <a href="{{route('admin.media.download',$prospectus->getFirstMedia('pdf'))}}" target="_blank">{{$prospectus->getFirstMedia('pdf')['name']}}</a>
                        </div>
                        @endif
                        @error('pdf')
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
                            &nbsp;&nbsp;&nbsp;<a class="btn btn-secondary" href="{{route('admin.faculty.index')}}"><i class="fa fa-fw fa-lg fa-times-circle"></i>Cancel</a>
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