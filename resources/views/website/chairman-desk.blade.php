<x-website-layout>
    <div class="custom-breadcrumb">
        <div class="container">
            <h1 class="custom-breadcrumb__title">Chairman's Desk</h1>
            <div class="custom-breadcrumb__nav" aria-label="breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span class="custom-breadcrumb__sep">/</span>
                <span class="custom-breadcrumb__current">Chairman's Desk</span>
            </div>
        </div>
    </div>

    <div class="site-main">
        <section class="ttm-row clearfix">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="text-center mb-4">
                            @if ($chairman->avatar)
                                <img src="{{ asset($chairman->avatar) }}" class="img-fluid rounded"
                                    alt="{{ $chairman->name }}" style="max-width: 300px;">
                            @endif
                            <h2 class="mt-3">{{ $chairman->name }}</h2>
                            @if ($chairman->designation)
                                <h5 class="text-muted">{{ $chairman->designation }}</h5>
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="section-title with-desc clearfix">
                            <div class="title-header">
                                <h5>Chairman's Desk</h5>
                                <h2 class="title">{{ $chairman->name }}</h2>
                            </div>
                            @if ($chairman->bio)
                                <div class="mb-4">
                                    {!! $chairman->bio !!}
                                </div>
                            @endif
                            @if ($chairman->message)
                                <blockquote class="ttm-blockquote">
                                    <i class="fa fa-quote-left"></i>
                                    <div class="blockquote-content">
                                        {!! $chairman->message !!}
                                    </div>
                                </blockquote>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <br><br><br>
</x-website-layout>
