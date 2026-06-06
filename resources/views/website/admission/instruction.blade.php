<x-website-layout>
    <div class="custom-breadcrumb">
        <div class="container">
            <h1 class="custom-breadcrumb__title">Student Instruction</h1>
            <div class="custom-breadcrumb__nav" aria-label="breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span class="custom-breadcrumb__sep">/</span>
                <span class="custom-breadcrumb__current">Student Instruction</span>
            </div>
        </div>
    </div>

    <div class="site-main" style="padding: 50px 0px">
        <section class="element-row element-style clearfix">
            <div class="container">
                <div class="row">
                    <div class="col-12 text-justify">
                        {{-- @if ($data->title)
                            <h3 class="mb-3">{{ $data->title }}</h3>
                        @endif --}}
                        {!! $data->body !!}
                        @if ($data->document)
                            <hr>
                            <a href="{{ asset('uploads/' . $data->document) }}" class="btn btn-primary" target="_blank">
                                <i class="fa fa-download"></i> Download
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-website-layout>
