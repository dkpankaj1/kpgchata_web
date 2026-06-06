<x-website-layout>
    <div class="custom-breadcrumb">
        <div class="container">
            <h1 class="custom-breadcrumb__title">Director's Desk</h1>
            <div class="custom-breadcrumb__nav" aria-label="breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span class="custom-breadcrumb__sep">/</span>
                <span class="custom-breadcrumb__current">Director's Desk</span>
            </div>
        </div>
    </div>

    <div class="site-main">
        <section class="ttm-row clearfix">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="text-center mb-4">
                            @if ($director->avatar)
                                <img src="{{ asset($director->avatar) }}" class="img-fluid rounded"
                                    alt="{{ $director->name }}" style="max-width: 300px;">
                            @else
                                <img src="{{ asset('assets/website/images/default-avatar.png') }}"
                                    class="img-fluid rounded" alt="Director" style="max-width: 300px;">
                            @endif
                            <h2 class="mt-3">{{ $director->name }}</h2>
                            @if ($director->designation)
                                <h5 class="text-muted">{{ $director->designation }}</h5>
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="section-title with-desc clearfix">
                            <div class="title-header">
                                <h5>Director's Desk</h5>
                                <h2 class="title">{{ $director->name }}</h2>
                            </div>
                            @if ($director->bio)
                                <div class="mb-4">
                                    {!! $director->bio !!}
                                </div>
                            @endif
                            @if ($director->message)
                                <blockquote class="ttm-blockquote">
                                    <i class="fa fa-quote-left"></i>
                                    <div class="blockquote-content">
                                        {!! $director->message !!}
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
