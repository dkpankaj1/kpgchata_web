<x-app-layout>
    @section('page-title','Notice Board')
    @section('page-slug','Create Notice')

    <div class="tile">
        <div class="tile-body">

            <form class="form-horizontal" method="POST" action="{{route('admin.notice.update',$notice)}}" enctype="multipart/form-data">
                @csrf
                @method('put')

                <!-- title -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Title</label>
                    <div class="col-md-8">
                        <input class="form-control @error('title') is-invalid @enderror @error('slug') is-invalid @enderror " type="text" name="title" placeholder="Notice Title" value="{{old('title',$notice->title)}}">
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
                        <textarea name="body" class="form-control" cols="30" rows="10">{{old('body',$notice->body)}}</textarea>
                        @error('body')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- pdf -->
                <div class="form-group row">
                    <label class="control-label col-md-3">PDF</label>
                    <div class="col-md-8">
                        <input class="form-control" type="file" name="pdf" accept="application/pdf">
                        @if(!is_null($notice->getFirstMedia('notice')))
                        <div class="mt-2">
                            <a href="{{route('admin.media.download',$notice->getFirstMedia('notice'))}}" target="_blank">{{$notice->getFirstMedia('notice')['name']}}</a>
                            <a href="{{route('admin.notice.destroy.media',$notice)}}" class="text-danger mx-2" onclick="event.preventDefault();document.getElementById('delete_media').submit()">Delete</a>
                        </div>
                        @endif
                        @error('pdf')
                        <span class="invalid-feedback d-block" role="alert">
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
                                <input class="form-check-input" type="checkbox" {{!is_null($notice->publish) ? "checked":" "}} name="publish">Publish
                            </label>
                        </div>
                    </div>
                </div>


                <!-- button -->
                <div class="tile-footer">
                    <div class="row">
                        <div class="col-md-8 col-md-offset-3">
                            <button type="submit" class="btn btn-primary" type="button"><i class="fa fa-fw fa-lg fa-check-circle"></i>Update</button>
                            &nbsp;&nbsp;&nbsp;<a class="btn btn-secondary" href="{{route('admin.notice.index')}}"><i class="fa fa-fw fa-lg fa-times-circle"></i>Cancel</a>
                        </div>
                    </div>
                </div>

            </form>

            @if(!is_null($notice->getFirstMedia('notice')))
            <form action="{{route('admin.notice.destroy.media',$notice)}}" id="delete_media" method="POST">
                @csrf
                @method('delete')
            </form>
            @endif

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