<x-website-layout>


    <!-- START IMAGE SLIDER -->

    <div class="container mt-4">
        <div class="row">
            <div class="col-xl-8 mb-3 p-0">
                <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
                    <ol class="carousel-indicators">
                        @foreach ($sliders as $slider)
                            <li data-target="#carouselExampleIndicators" data-slide-to="{{ $slider->order }}"
                                class=" @if ($slider->order == 0) active @endif"></li>
                        @endforeach
                    </ol>
                    <div class="carousel-inner">
                        @foreach ($sliders as $slider)
                            <div class="carousel-item @if ($slider->order == 0) active @endif">
                                <img class="d-block w-100"
                                    src="{{ $slider->getFirstMediaUrl('image-slider', 'image-slider') }}"
                                    alt="First slide">
                                <div class="carousel-caption d-none d-md-block">
                                    {{-- @if (isset($slider->caption))
                                {!! $slider->caption!!}
                                @endif --}}
                                </div>
                            </div>
                        @endforeach

                    </div>
                    <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="sr-only">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="sr-only">Next</span>
                    </a>
                </div>
            </div>
            <div class="col-xl-4 mb-3">

                <div class="card bg-main">
                    <div class="card-header">
                        <h5 class="mb-0 text-light">Notice Board</h5>
                    </div>
                    <div class="card-body" style="max-height: 225px;">
                        <aside class="widget post-widget">
                            <ul class="widget-post ttm-recent-post-list mb-3">
                                @foreach ($notices as $notice)
                                    <li class=" bg-light rounded">
                                        <div class="p-2">
                                            <a href="{{ route('notice-board.show', $notice) }}">
                                                {{ Illuminate\Support\Str::limit($notice->title, 40) }}
                                            </a>
                                            <span class="post-date">
                                                <i class="fa fa-calendar"></i>
                                                {{ App\Utilities\AppHelper::get_time_ago((int) $notice->publish) }}
                                            </span>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </aside>

                    </div>

                    <div class="card-footer">
                        <a href="#" class="btn btn-sm btn-dark">View All
                            Notices</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- END IMAGE SLIDER -->

    <!--site-main start-->
    <div class="site-main">
        <!-- aboutus-section -->
        <section class="aboutus-section-style2 clearfix my-3 ttm-bgcolor-grey border">
            <div class="container">
                <div class="row no-gutters align-items-center">
                    <!-- row -->
                    <div class="col-lg-12">
                        <div class="spacing-4 ttm-bgcolor-grey res-991-mt-30">
                            <!-- section title -->
                            <div class="section-title with-desc clearfix">
                                <div class="title-header">
                                    <h5>{{ $about->subheading }}</h5>
                                    <h2 class="title">{{ $about->heading }}</h2>
                                </div>
                                <div class="title-desc">
                                    {!! $about->body !!}
                                </div>
                                <a href="{{ route('about') }}" class="py-3">Read More..</a>
                            </div><!-- section title end -->
                        </div>
                    </div>

                </div>
                <!-- row end -->

            </div>
        </section>
        <!-- aboutus-section end -->


        <div class="container-fluid  my-3">
            <div class="container py-5 ">
                <div class="row g-4">
                    <!-- Why Choose Us -->
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-header text-center bg-main text-light">
                                <span class="number-circle">01 </span> Why Choose Us
                            </div>
                            <div class="card-body">
                                <p class="card-text">
                                    हम अपने विद्यार्थियों के प्रति तत्पर, विनम्र एवं संवेदनशील रहेंगे। हम युवा भारत की
                                    भाषा
                                    बोलेंगे और संवेदनशील बने रहेंगे। हम शिक्षा का वह स्तर बनायेंगे, जो हमारे
                                    विद्यार्थियों
                                    के सपनों को पूरा कर सके। उत्कृष्टता प्राप्ति के अत्याधुनिक प्रोद्यौगिकी अपनायेंगे।
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- Our Mission -->
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-header text-center bg-main text-light">
                                <span class="number-circle">02 </span> Our Mission
                            </div>
                            <div class="card-body">
                                <p class="card-text">
                                    विद्यार्थी के व्यक्तित्व का बहुआयामी विकास सुनिश्चित करते हुए उसे लक्ष्य तक पहुंचने
                                    हेतु
                                    काबिल बनाना तथा उसके अन्तर्मन में मानवीय गुणों को विकसित करना।
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- Our Vision -->
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-header text-center bg-main text-light">
                                <span class="number-circle">03 </span> Our Vision
                            </div>
                            <div class="card-body">
                                <p class="card-text">
                                    बौद्धिक, नैतिक और आध्यात्मिक रूप से स्वस्थ और प्रतिबद्ध नागरिकों का एक वर्ग बनाना जो
                                    उच्च क्षमता के मानव संसाधन बनेंगे।
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <!-- best student -->
        {{-- <section class="only-testimonial-section  bg-img8 clearfix p-3">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <!-- section title -->
                        <div class="section-title text-center with-desc clearfix">
                            <div class="title-header">
                                <!-- <h5>Our Best Students</h5> -->
                                <h2 class="title"><span>Our Best Students</span></h2>
                            </div>
                        </div><!-- section title end -->
                    </div>
                </div>
                <!-- row end -->
                <!-- row -->
                <div class="row">
                    <div class="services-slide owl-carousel owl-theme owl-loaded" data-item="3" data-nav="false"
                        data-dots="false" data-auto="false">
                        @foreach ($bestStudents as $student)
                            <div class="featured-imagebox featured-imagebox-blog">
                                <div class="featured-thumbnail">
                                    <!-- featured-thumbnail -->
                                    <img class="img-fluid"
                                        src="{{ $student->getFirstMediaUrl('best-student', 'avatar') }}" alt="">

                                    <div class="ttm-box-view-overlay"></div>
                                </div>
                                <div class="featured-content">
                                    <!-- featured-content -->
                                    <div class="featured-title">
                                        <!-- featured-title -->
                                        <h5>{{ $student->name }}</h5>
                                    </div>
                                    <div class="post-meta">
                                        <!-- post-meta -->
                                        <span class="ttm-meta-line"><i
                                                class="fa fa-calendar"></i>{{ $student->studentSession->academy_session }}</span>
                                        <span class="ttm-meta-line"><i class="fa fa-user"></i>
                                            {{ $student->class }}</span>

                                    </div>
                                    <div class="featured-desc">
                                        <!-- featured-description -->
                                        {!! $student->description !!}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <!-- row end-->
            </div>
        </section> --}}


        <!-- fid-section -->
        <section class="ttm-row fid_2-section ttm-bgcolor-darkgrey ttm-bg ttm-bgimage-yes bg-img10 clearfix py-2">
            <div class="ttm-row-wrapper-bg-layer ttm-bg-layer"></div>
            <div class="container">
                <!-- row -->
                <div class="row">
                    @foreach ($fects as $fact)
                        <div class="col-md-3 col-sm-6">
                            <!--  ttm-icon -->
                            <div class="ttm-fid inside ttm-fid-view-topicon">
                                <div class="ttm-fid-icon-wrapper">
                                    <div class="ttm-icon ttm-icon_element-bgcolor-skincolor ttm-icon_element-size-lg">
                                        {!! $fact->icon !!}
                                    </div>
                                </div>
                                <div class="ttm-fid-contents">
                                    <!--  ttm-fid-contents -->
                                    <h4><span data-appear-animation="animateDigits" data-from="0"
                                            data-to="{{ $fact->count }}" data-interval="5" data-before="+"
                                            data-before-style="sup" data-after="+" data-after-style="sub">
                                            {{ $fact->count }}
                                        </span>
                                    </h4>
                                    <h3 class="ttm-fid-title">{{ $fact->title }}</h3><!--  ttm-fid-title -->
                                </div><!-- ttm-fid-contents end -->
                            </div>
                        </div>
                    @endforeach
                </div>
                <!-- row end-->
            </div>
        </section>
        <!-- fid-section end -->

        <!-- our event -->
        <section class="ttm-row blog-section clearfix">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <!-- section title -->
                        <div class="section-title text-center with-desc clearfix">
                            <div class="title-header">
                                <h5>Latest Event</h5>
                                <h2 class="title">Check out our <span>Latest Event</span></h2>
                            </div>
                        </div><!-- section title end -->
                    </div>
                </div>
                <!-- row -->
                <div class="row">
                    <!-- blog-slide -->
                    <div class="blog-slide owl-carousel owl-theme owl-loaded " data-item="3" data-nav="false"
                        data-dots="false" data-auto="false">
                        @if ($events)
                            @foreach ($events as $event)
                                <div class="featured-imagebox featured-imagebox-blog border">
                                    <div class="featured-thumbnail border-bottom">
                                        <!-- featured-thumbnail -->
                                        <img class="img-fluid" src="{{ $event->getFirstMediaUrl('banner', 'card') }}"
                                            alt="">
                                        <div class="ttm-blog-overlay-iconbox">
                                            <a href="{{ route('events.show', $event) }}"><i
                                                    class="ti ti-plus"></i></a>
                                        </div>
                                        <div class="ttm-box-view-overlay"></div>
                                    </div>
                                    <div class="featured-content">
                                        <!-- featured-content -->
                                        <div class="featured-title">
                                            <!-- featured-title -->
                                            <h5><a
                                                    href="{{ route('events.show', $event) }}">{{ Illuminate\Support\Str::limit($event->title, 40) }}</a>
                                            </h5>
                                        </div>
                                        <div class="post-meta">
                                            <!-- post-meta -->
                                            <span class="ttm-meta-line"><i
                                                    class="fa fa-calendar"></i>{{ $event->event_date }}</span>
                                            <span class="ttm-meta-line"><i
                                                    class="fa fa-map-marker"></i>{{ $event->event_place }}</span>

                                        </div>
                                        <div class="featured-desc">
                                            <!-- featured-description -->
                                            <p>{{ Illuminate\Support\Str::limit($event->summary, 60) }}</p>
                                        </div>
                                        <a class="ttm-btn ttm-btn-size-sm ttm-btn-color-skincolor btn-inline ttm-icon-btn-right mt-20"
                                            href="{{ route('events.show', $event) }}">Read More <i
                                                class="ti ti-angle-double-right"></i></a>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            No Event Found..
                        @endif
                    </div>
                </div><!-- row end -->
            </div>
        </section>
        <!-- process-section end -->

        <!-- testimonial-section end -->
        <section class="ttm-row only-testimonial-section bg-img11 clearfix">
            <div class="container">
                <div class="row">
                    <!-- row -->
                    <div class="col-lg-12">
                        <!-- section title -->
                        <div class="section-title with-desc text-center clearfix">
                            <div class="title-header">
                                <h5>Testmonial</h5>
                                <h2 class="title">What People Say About
                                    <span>{{ strip_tags($site_name['body']) }}</span>
                                </h2>
                            </div>
                        </div><!-- section title end -->
                    </div>
                </div>
                <div class="row">
                    <!-- row -->
                    <div class="col-md-8 offset-md-2">
                        <div class="testimonial-slide style1 owl-carousel pt-0" data-item="1" data-nav="false"
                            data-dots="false" data-auto="false">
                            @foreach ($testmonials as $testmonial)
                                <!-- testimonials -->
                                <div class="testimonials text-center">
                                    <div class="testimonial-content">
                                        <!-- testimonials-content -->
                                        <div class="testimonial-avatar">
                                            <div class="testimonial-img">
                                                <!-- testimonials-img -->
                                                <img class="img-center"
                                                    src="{{ $testmonial->getFirstMediaUrl('avatar', 'avatar') }}"
                                                    alt="testimonial-img">
                                            </div>
                                        </div>
                                        {!! $testmonial->msg !!}
                                        <div class="ttm-ratting-star">
                                            @for ($count = 1; $count <= 5; $count++)
                                                @if ($count <= $testmonial->rating)
                                                    <i class="fa fa-star"></i>
                                                @endif
                                            @endfor
                                        </div>
                                        <div class="testimonial-caption">
                                            <!-- testimonials-caption -->
                                            <h6>{{ $testmonial->name }}</h6>
                                        </div>
                                    </div>
                                </div>
                                <!-- testimonials END -->
                            @endforeach
                        </div>
                    </div>
                </div><!-- row end -->
            </div>
        </section>
        <!-- testimonial-section end -->

    </div>
    <!--site-main end-->

</x-website-layout>
