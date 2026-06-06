<x-website-layout>
    <div class="custom-breadcrumb">
        <div class="container">
            <h1 class="custom-breadcrumb__title">About US</h1>
            <div class="custom-breadcrumb__nav" aria-label="breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span class="custom-breadcrumb__sep">/</span>
                <span class="custom-breadcrumb__current">About</span>
            </div>
        </div>
    </div>

    <!--site-main start-->
    <div class="site-main">
        <!-- aboutus-section -->
        <section class="ttm-row aboutus-section clearfix">
            <div class="container">
                <div class="row">
                    <!-- row -->
                    <div class="col-lg-6">
                        <!-- section title -->
                        <div class="section-title with-desc clearfix">
                            <div class="title-header">
                                <h5>About us</h5>
                                <h2 class="title">
                                    {{ $about->heading }}
                                </h2>
                            </div>
                            {!! $about->body !!}
                        </div><!-- section title end -->
                        <!-- row -->
                    </div>
                    <div class="col-lg-6">
                        <div class="position-relative res-991-mt-30">
                            <!-- ttm_single_image-wrapper -->
                            <div class="ttm_single_image-wrapper text-sm-center">
                                <img class="img-fluid" src="{{ $about->image_url }}" title="single-img-seven"
                                    alt="single-img-seven">
                            </div><!-- ttm_single_image-wrapper end -->
                        </div>
                    </div>
                </div>
                <!-- row end -->
            </div>

        </section>
        <!-- aboutus-section end -->
    </div>
    <!--site-main end-->

    <!-- testimonial-section -->
    <section class="ttm-row only-testimonial-section bg-img11 clearfix" style="background: #f5f6fa;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-title with-desc text-center clearfix">
                        <div class="title-header">
                            <h5>Testimonial</h5>
                            <h2 class="title">What People Say About Us</h2>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <div class="testimonial-slide style1 owl-carousel pt-0" data-item="1" data-nav="false"
                        data-dots="false" data-auto="false">
                        @foreach ($testimonials as $testimonial)
                            <div class="testimonials text-center">
                                <div class="testimonial-content">
                                    <div class="testimonial-avatar">
                                        <div class="testimonial-img">
                                            <img class="img-center" src="{{ asset($testimonial->avatar) }}"
                                                alt="testimonial-img">
                                        </div>
                                    </div>
                                    {!! $testimonial->msg !!}
                                    <div class="ttm-ratting-star">
                                        @for ($count = 1; $count <= 5; $count++)
                                            @if ($count <= $testimonial->rating)
                                                <i class="fa fa-star"></i>
                                            @endif
                                        @endfor
                                    </div>
                                    <div class="testimonial-caption">
                                        <h6>{{ $testimonial->name }}</h6>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- testimonial-section end -->

    <section>
        <div class="container">
            <div class="row g-4 py-3">
                @foreach ($highlights as $highlight)
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-header text-center bg-main text-light">
                                <span class="number-circle">0{{ $highlight->order }} </span>
                                {{ $highlight->title }}
                            </div>
                            <div class="card-body">
                                <p class="card-text">{{ $highlight->body }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <br><br><br>
</x-website-layout>
