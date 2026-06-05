<x-app-layout>
    @section('page-title', 'Notice Board')
    @section('page-slug', 'Create Notice')

    <div class="tile">
        <div class="tile-body">

            <form class="form-horizontal" method="POST" action="{{ route('admin.notice.store') }}"
                enctype="multipart/form-data">
                @csrf

                <!-- title -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Title <span class="text-danger">*</span></label>
                    <div class="col-md-8">
                        <input
                            class="form-control @error('title') is-invalid @enderror @error('slug') is-invalid @enderror"
                            type="text" name="title" placeholder="Enter notice title" value="{{ old('title') }}">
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
                    <label class="control-label col-md-3">Description <span class="text-danger">*</span></label>
                    <div class="col-md-8">
                        <textarea name="body" class="form-control @error('body') is-invalid @enderror" cols="30" rows="10"></textarea>
                        @error('body')
                            <span class="invalid-feedback d-block" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <!-- pdf -->
                <div class="form-group row">
                    <label class="control-label col-md-3">PDF Document</label>
                    <div class="col-md-8">
                        <input class="form-control @error('pdf') is-invalid @enderror" type="file" name="pdf"
                            accept="application/pdf">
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
                                <input class="form-check-input" type="checkbox" name="publish">Publish
                            </label>
                        </div>
                    </div>
                </div>

                <!-- button -->
                <div class="tile-footer">
                    <div class="row">
                        <div class="col-md-8 col-md-offset-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-fw fa-lg fa-check-circle"></i> Create
                            </button>
                            &nbsp;&nbsp;&nbsp;
                            <a class="btn btn-secondary" href="{{ route('admin.notice.index') }}">
                                <i class="fa fa-fw fa-lg fa-times-circle"></i> Cancel
                            </a>
                        </div>
                    </div>
                </div>

            </form>

        </div>
    </div>

</x-app-layout>
