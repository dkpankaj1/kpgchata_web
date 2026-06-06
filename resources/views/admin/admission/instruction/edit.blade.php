<x-app-layout>
    @section('page-title', 'Admission')
    @section('page-slug', 'Edit Student Instruction')

    <div class="row">
        <div class="col-md-8">
            <div class="tile">
                <div class="tile-title-w-btn">
                    <h3 class="title"><i class="fa fa-edit"></i> Edit Student Instruction</h3>
                </div>

                <div class="tile-body">
                    <form method="POST" action="{{ route('admin.admission.instruction.edit') }}"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="title">Title <span class="text-danger">*</span></label>
                            <input class="form-control @error('title') is-invalid @enderror" type="text"
                                id="title" name="title" placeholder="Enter title"
                                value="{{ old('title', $data->title) }}" autofocus>
                            @error('title')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="body">Body Content <span class="text-danger">*</span></label>
                            <textarea name="body" id="body" class="form-control @error('body') is-invalid @enderror" rows="15"
                                placeholder="Write content...">{{ old('body', $data->body) }}</textarea>
                            @error('body')
                                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                            <small class="form-text text-muted">HTML tags are supported.</small>
                        </div>

                        <div class="form-group">
                            <label for="document">Document</label>
                            @if ($data->document)
                                <div class="mb-2">
                                    <span class="badge badge-info">
                                        <i class="fa fa-file"></i> {{ basename($data->document) }}
                                    </span>
                                    <a href="{{ asset('uploads/' . $data->document) }}" target="_blank"
                                        class="btn btn-sm btn-outline-secondary ml-2">
                                        <i class="fa fa-download"></i> View
                                    </a>
                                </div>
                            @endif
                            <div class="custom-file">
                                <input type="file" name="document" id="document"
                                    class="custom-file-input @error('document') is-invalid @enderror"
                                    accept=".pdf,.doc,.docx,.jpeg,.png,.jpg">
                                <label class="custom-file-label" for="document">Choose file...</label>
                            </div>
                            @error('document')
                                <span class="invalid-feedback d-block"><strong>{{ $message }}</strong></span>
                            @enderror
                            <small class="form-text text-muted">Accepted: PDF, DOC, DOCX, JPG, PNG (Max: 5MB). Leave
                                empty to keep current.</small>
                        </div>

                        <div class="tile-footer">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-check-circle"></i> Update
                            </button>
                            <a class="btn btn-secondary" href="{{ route('admin.dashboard') }}">
                                <i class="fa fa-times-circle"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="tile">
                <div class="tile-title-w-btn">
                    <h3 class="title"><i class="fa fa-info-circle"></i> Info</h3>
                </div>
                <div class="tile-body">
                    <p class="text-muted">This content appears on the <strong>Student Instruction</strong> page of the
                        public website.</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fa fa-check text-success"></i> Title is required</li>
                        <li class="mb-2"><i class="fa fa-check text-success"></i> Body supports HTML</li>
                        <li class="mb-2"><i class="fa fa-check text-success"></i> Upload a PDF/DOC for download</li>
                        <li><i class="fa fa-check text-success"></i> Leave file empty to keep current</li>
                    </ul>
                    <hr>
                    <a href="{{ route('student-instruction') }}" target="_blank"
                        class="btn btn-outline-primary btn-block">
                        <i class="fa fa-eye"></i> View Live Page
                    </a>
                </div>
            </div>
        </div>
    </div>

    @section('page-script')
        <script>
            document.getElementById('document').addEventListener('change', function(e) {
                const label = document.querySelector('.custom-file-label');
                label.textContent = e.target.files.length ? e.target.files[0].name : 'Choose file...';
            });
        </script>
    @endsection

</x-app-layout>
