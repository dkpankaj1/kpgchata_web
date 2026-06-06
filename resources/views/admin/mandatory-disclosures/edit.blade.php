<x-app-layout>
    @section('page-title', 'Mandatory Disclosures')
    @section('page-slug', 'Edit Disclosure')

    <div class="tile">
        <div class="tile-body">

            <form class="form-horizontal" method="POST"
                action="{{ route('admin.mandatory-disclosures.update', $disclosure) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- name -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Name <span class="text-danger">*</span></label>
                    <div class="col-md-8">
                        <input class="form-control @error('name') is-invalid @enderror" type="text" name="name"
                            placeholder="Enter unique name" value="{{ old('name', $disclosure->name) }}">
                        @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <!-- title -->
                <div class="form-group row">
                    <label class="control-label col-md-3">Title <span class="text-danger">*</span></label>
                    <div class="col-md-8">
                        <input class="form-control @error('title') is-invalid @enderror" type="text" name="title"
                            placeholder="Enter disclosure title" value="{{ old('title', $disclosure->title) }}">
                        @error('title')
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
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" cols="30"
                            rows="10">{{ old('description', $disclosure->description) }}</textarea>
                        @error('description')
                            <span class="invalid-feedback d-block" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                </div>

                <!-- document -->
                <div class="form-group row">
                    <label class="control-label col-md-3">PDF Document</label>
                    <div class="col-md-8">
                        <input class="form-control @error('document') is-invalid @enderror" type="file"
                            name="document" accept="application/pdf">
                        @if ($disclosure->document)
                            <div class="mt-2">
                                <a href="{{ asset('uploads/' . $disclosure->document) }}" target="_blank">
                                    <i class="fa fa-file-pdf-o"></i> {{ basename($disclosure->document) }}
                                </a>
                                <span class="text-muted small">(upload a new file to replace)</span>
                            </div>
                        @endif
                        @error('document')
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
                                <input class="form-check-input" type="checkbox" name="publish"
                                    {{ $disclosure->is_publish ? 'checked' : '' }}>Publish
                            </label>
                        </div>
                    </div>
                </div>

                <!-- button -->
                <div class="tile-footer">
                    <div class="row">
                        <div class="col-md-8 col-md-offset-3">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-fw fa-lg fa-check-circle"></i> Update
                            </button>
                            &nbsp;&nbsp;&nbsp;
                            <a class="btn btn-secondary" href="{{ route('admin.mandatory-disclosures.index') }}">
                                <i class="fa fa-fw fa-lg fa-times-circle"></i> Cancel
                            </a>
                        </div>
                    </div>
                </div>

            </form>

        </div>
    </div>

</x-app-layout>
