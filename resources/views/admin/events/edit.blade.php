<x-app-layout>
    @section('page-title','Event Manager')
    @section('page-slug','Create Event')

    <div class="tile">
        <div class="tile-body">

            <form class="form-horizontal" method="POST" action="{{route('admin.event.update',$event)}}" enctype="multipart/form-data">
                @csrf
                @method('put')

                <!-- title -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Title</label>
                    <div class="col-md-8">
                        <input class="form-control @error('title') is-invalid @enderror @error('title') is-invalid @enderror " type="text" name="title" placeholder="Event Title" value="{{old('title',$event->title)}}">
                        @error('title')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                        @error('slug')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- place -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Event Place</label>
                    <div class="col-md-8">
                        <input class="form-control @error('event_place') is-invalid @enderror @error('event_place') is-invalid @enderror " type="text" name="event_place" placeholder="Event Place" value="{{old('event_place',$event->event_place)}}">
                        @error('event_place')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- date -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Event Date</label>
                    <div class="col-md-8">
                        <input class="form-control @error('event_date') is-invalid @enderror @error('event_date') is-invalid @enderror " type="date" name="event_date" value="{{old('event_date',$event->event_date)}}">
                        @error('event_date')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- summary -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Summary</label>
                    <div class="col-md-8">
                        <textarea class="form-control @error('summary') is-invalid @enderror @error('summary') is-invalid @enderror " name="summary" cols="30" rows="5">{{old('summary',$event->summary)}}</textarea>
                        @error('summary')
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
                        <textarea name="body" id="editor" class="form-control" cols="30" rows="10">{{old('body',$event->body)}}</textarea>
                        @error('body')
                        <span class="invalid-feedback d-block" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- pdf -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Banner</label>
                    <div class="col-md-8">
                        <input class="form-control" type="file" name="banner" accept="image/jpeg, image/png, image/gif">
                        @if(!is_null($event->getFirstMedia('banner')))
                        <div class="mt-2">
                            <a href="{{route('admin.media.download',$event->getFirstMedia('banner')['id'])}}" target="_blank">{{$event->getFirstMedia('banner')['name']}}</a>
                            <a href="{{route('admin.event.destroy.media',$event)}}" class="text-danger mx-2" onclick="event.preventDefault();document.getElementById('delete_media').submit()">Delete</a>
                        </div>
                        @endif
                        @error('banner')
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
                                <input class="form-check-input" type="checkbox" {{!is_null($event->publish) ? "checked":" "}} name="publish">Publish
                            </label>
                        </div>
                    </div>
                </div>


                <!-- button -->
                <div class="tile-footer">
                    <div class="row">
                        <div class="col-md-8 col-md-offset-3">
                            <button type="submit" class="btn btn-primary" type="button"><i class="fa fa-fw fa-lg fa-check-circle"></i>Update</button>
                            &nbsp;&nbsp;&nbsp;<a class="btn btn-secondary" href="{{route('admin.event.index')}}"><i class="fa fa-fw fa-lg fa-times-circle"></i>Cancel</a>
                        </div>
                    </div>
                </div>

            </form>

            @if(!is_null($event->getFirstMedia('banner')))
            <form action="{{route('admin.event.destroy.media',$event)}}" id="delete_media" method="POST">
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
            selector: 'textarea#editor',
            plugins: 'anchor autolink charmap codesample emoticons link lists searchreplace table visualblocks wordcount',
            toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
        });
    </script>
    @endsection

</x-app-layout>