<x-app-layout>
    @section('page-title','Best Student')
    @section('page-slug','Create')

    <div class="tile">
        <div class="tile-body">

            <form class="form-horizontal" method="POST" action="{{route('admin.best-student.update',$student)}}" enctype="multipart/form-data">
                @csrf
                @method('put')

                <!-- name -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Name</label>
                    <div class="col-md-8">
                        <input class="form-control @error('name') is-invalid @enderror" type="text" name="name" placeholder="Name" value="{{old('name',$student->name)}}">
                        @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- calss -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Class</label>
                    <div class="col-md-8">
                        <input class="form-control @error('class') is-invalid @enderror" type="text" name="class" placeholder="Class" value="{{old('class',$student->class)}}">
                        @error('class')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- summary -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Description</label>
                    <div class="col-md-8">
                        <textarea class="form-control @error('description') is-invalid @enderror " name="description" id="" cols="30" rows="10">{{old('description',$student->description)}}</textarea>
                        @error('description')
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
                        <select class="form-control @error('academy_session_id') is-invalid @endif" name="academy_session_id">
                            <option> select session</option>
                            @foreach($years as $year)
                            <option {{ $year->id == old('academy_session_id',$student->academy_session_id) ? "selected" : "" }} value="{{$year->id}}">{{$year->academy_session}}</option>
                            @endforeach
                        </select>
                        @error('academy_session_id')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- pdf -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Picture</label>
                    <div class="col-md-8">
                        <input class="form-control" type="file" name="avatar" accept="image/jpeg, image/png, image/gif">
                        <div class="mt-2">
                            <a href="{{route('admin.media.download',$student->getFirstMedia())}}" target="_blank">{{$student->getFirstMedia()['name']}}</a>
                        </div>
                        @error('avatar')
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
                                <input class="form-check-input" type="checkbox" name="publish" {{!is_null($student->publish) ? "checked":" "}}>Publish
                            </label>
                        </div>
                    </div>
                </div>


                <!-- button -->
                <div class="tile-footer">
                    <div class="row">
                        <div class="col-md-8 col-md-offset-3">
                            <button type="submit" class="btn btn-primary" type="button"><i class="fa fa-fw fa-lg fa-check-circle"></i>Update</button>
                            &nbsp;&nbsp;&nbsp;<a class="btn btn-secondary" href="{{route('admin.best-student.index')}}"><i class="fa fa-fw fa-lg fa-times-circle"></i>Cancel</a>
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
            selector: 'textarea#editor',
            plugins: 'anchor autolink charmap codesample emoticons link lists searchreplace table visualblocks wordcount',
            toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table | align lineheight | numlist bullist indent outdent | emoticons charmap | removeformat',
        });
    </script>
    @endsection

</x-app-layout>