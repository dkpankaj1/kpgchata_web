<x-website-layout>
    <div class="custom-breadcrumb">
        <div class="container">
            <h1 class="custom-breadcrumb__title">Principal's Desk</h1>
            <div class="custom-breadcrumb__nav" aria-label="breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span class="custom-breadcrumb__sep">/</span>
                <span class="custom-breadcrumb__current">Principal's Desk</span>
            </div>
        </div>
    </div>

    <div class="site-main">
        <section class="ttm-row clearfix">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="text-center mb-4">
                            @if ($principal->avatar)
                                <img src="{{ asset($principal->avatar) }}" class="img-fluid rounded"
                                    alt="{{ $principal->name }}" style="max-width: 300px;">
                            @else
                                <img src="{{ asset('assets/website/images/default-avatar.png') }}"
                                    class="img-fluid rounded" alt="Principal" style="max-width: 300px;">
                            @endif
                            <h2 class="mt-3">{{ $principal->name }}</h2>
                            @if ($principal->designation)
                                <h5 class="text-muted">{{ $principal->designation }}</h5>
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="section-title with-desc clearfix">
                            <div class="title-header">
                                <h5>Principal's Desk</h5>
                                <h2 class="title">{{ $principal->name }}</h2>
                            </div>
                            @if ($principal->bio)
                                <div class="mb-4">
                                    {!! $principal->bio !!}
                                </div>
                            @endif
                            @if ($principal->message)
                                <blockquote class="ttm-blockquote">
                                    <i class="fa fa-quote-left"></i>
                                    <div class="blockquote-content">
                                        {!! $principal->message !!}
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
