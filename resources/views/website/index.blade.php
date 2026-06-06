<x-website-layout>

    <style>
        .notice-board-card {
            border: 0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 12px 28px rgba(18, 38, 63, 0.12);
        }

        .notice-board-card .card-header {
            border-bottom: 0;
            padding: 14px 18px;
            background: #222c40;
        }

        .notice-title-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .notice-title-wrap .icon {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
        }

        .notice-board-body {
            background: #f8fbff;
            max-height: 255px;
            overflow-y: auto;
            padding: 10px;
        }

        .notice-board-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .notice-item {
            margin-bottom: 8px;
            border-left: 4px solid #0f4c81;
            border-radius: 10px;
            background: #ffffff;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .notice-item:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 16px rgba(15, 76, 129, 0.12);
        }

        .notice-item.notice-item-latest {
            border-left-color: #d9534f;
            animation: latestNoticeBlink 1.1s ease-in-out infinite;
        }

        .notice-item.notice-item-latest .notice-link::after {
            content: ' NEW';
            color: #d9534f;
            font-size: 11px;
            font-weight: 700;
            margin-left: 6px;
        }

        @keyframes latestNoticeBlink {

            0%,
            100% {
                box-shadow: 0 0 0 rgba(217, 83, 79, 0);
                background: #ffffff;
            }

            50% {
                box-shadow: 0 0 0 3px rgba(217, 83, 79, 0.28);
                background: #fff7f7;
            }
        }

        .notice-link {
            display: block;
            color: #17324d;
            font-weight: 600;
            line-height: 1.35;
            text-decoration: none;
            margin-bottom: 4px;
        }

        .notice-link:hover {
            color: #0f4c81;
            text-decoration: underline;
        }

        .notice-date {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: #5c6b7a;
        }

        .notice-board-card .card-footer {
            background: #ffffff;
            border-top: 1px solid #e8eef5;
            padding: 10px;
        }

        .notice-btn {
            width: 100%;
            border-radius: 8px;
            font-weight: 600;
            background-color: #222c40;
        }

        /* ── Director Message Section ── */
        .director-msg-section {
            background: #f5f6fa;
        }

        .director-msg-wrapper {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
            align-items: stretch;
        }

        .director-msg__photo {
            flex: 0 0 calc(45% - 15px);
            position: relative;
            min-height: 460px;
            background: linear-gradient(180deg, #eef2f7 0%, #d0d7e3 100%);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 28px rgba(18, 38, 63, 0.10);
        }

        .director-msg__photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center top;
        }

        .director-msg__photo-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 80px;
            color: rgba(30, 38, 55, 0.15);
            min-height: 460px;
        }

        .director-msg__photo-label {
            position: absolute;
            bottom: 18px;
            left: 20px;
            right: 20px;
            background: rgba(30, 38, 55, 0.85);
            color: #fff;
            padding: 14px 20px;
            border-radius: 10px;
            text-align: center;
            backdrop-filter: blur(8px);
        }

        .director-msg__photo-label .name {
            font-size: 18px;
            font-weight: 700;
            display: block;
            line-height: 1.3;
        }

        .director-msg__photo-label .role {
            font-size: 12px;
            font-weight: 500;
            opacity: 0.8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .director-msg__content {
            flex: 1;
            padding: 36px 40px 32px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 10px 28px rgba(18, 38, 63, 0.10);
        }

        .director-msg__tag {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            color: #c0392b;
            background: #fef0ef;
            padding: 5px 16px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 14px;
            align-self: flex-start;
        }

        .director-msg__title {
            font-size: 28px;
            font-weight: 700;
            color: #1e2637;
            margin-bottom: 20px;
            line-height: 1.3;
            position: relative;
        }

        .director-msg__title::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: linear-gradient(135deg, #0f4c81 0%, #1e2637 100%);
            margin-top: 14px;
            border-radius: 2px;
        }

        .director-msg__text {
            font-size: 14.5px;
            color: #5c6b7a;
            line-height: 1.85;
            margin-bottom: 24px;
        }

        .director-msg__footer {
            display: flex;
            align-items: center;
            gap: 14px;
            padding-top: 20px;
            border-top: 1px solid #eef1f7;
            margin-bottom: 18px;
        }

        .director-msg__footer-avatar {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            overflow: hidden;
            background: #eef2f7;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .director-msg__footer-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .director-msg__footer-avatar i {
            font-size: 24px;
            color: rgba(30, 38, 55, 0.25);
        }

        .director-msg__footer-info .name {
            font-size: 15px;
            font-weight: 700;
            color: #1e2637;
            display: block;
            line-height: 1.2;
        }

        .director-msg__footer-info .role {
            font-size: 12px;
            color: #7a8793;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .director-msg__btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #fff;
            text-decoration: none;
            padding: 11px 26px;
            background: linear-gradient(135deg, #1e2637 0%, #0f4c81 100%);
            border-radius: 26px;
            transition: all 0.25s ease;
            align-self: flex-start;
        }

        .director-msg__btn:hover {
            background: linear-gradient(135deg, #0f4c81 0%, #1e2637 100%);
            color: #fff;
            text-decoration: none;
            box-shadow: 0 6px 20px rgba(15, 76, 129, 0.35);
        }

        .director-msg__btn .fa-arrow-right {
            transition: transform 0.25s ease;
        }

        .director-msg__btn:hover .fa-arrow-right {
            transform: translateX(4px);
        }

        @media (max-width: 991px) {
            .director-msg-wrapper {
                gap: 20px;
            }

            .director-msg__photo {
                flex: 0 0 100%;
                min-height: 340px;
            }

            .director-msg__content {
                padding: 24px 20px 28px;
            }

            .director-msg__title {
                font-size: 23px;
            }
        }
    </style>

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
                                <img class="d-block w-100" src="{{ $slider->image_url }}" alt="First slide">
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

                <div class="card notice-board-card">
                    <div class="card-header">
                        <div class="notice-title-wrap">
                            <span class="icon"><i class="fa fa-bullhorn"></i></span>
                            <div>
                                <h5 class="mb-0 text-light">Notifications</h5>
                                <small class="text-light d-block" style="opacity:.85;">Latest updates and
                                    announcements</small>
                            </div>
                        </div>
                    </div>
                    <div class="card-body notice-board-body">
                        <aside class="widget post-widget">
                            <ul class="widget-post ttm-recent-post-list notice-board-list">
                                @forelse ($notices as $notice)
                                    <li class="notice-item {{ $loop->first ? 'notice-item-latest' : '' }}">
                                        <div class="p-2">
                                            <a class="notice-link" href="{{ route('notice-board.show', $notice) }}">
                                                {{ Illuminate\Support\Str::limit($notice->title, 40) }}
                                            </a>
                                            <span class="notice-date">
                                                <i class="fa fa-calendar"></i>
                                                {{ $notice->created_at->diffForHumans() }}
                                            </span>
                                        </div>
                                    </li>
                                @empty
                                    <li class="notice-item" style="border-left-color:#d2dae3;">
                                        <div class="p-2 text-center text-muted">No notices available.</div>
                                    </li>
                                @endforelse
                            </ul>
                        </aside>

                    </div>

                    <div class="card-footer">
                        <a href="{{ route('notice-board') }}" class="btn btn-sm btn-dark notice-btn">View All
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
            </div>
        </section>
        <!-- aboutus-section end -->

        <section>
            <div class="container">
                <div class="row g-4 py-3">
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
        </section>

        <!-- director message section -->
        @if ($director)
            <section class="director-msg-section py-5 my-4">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="text-center mb-4">
                                <img src="{{ asset($director->avatar) }}" class="img-fluid rounded"
                                    alt="{{ $director->name }}" style="max-width: 300px;">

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
        @endif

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
                                        src="{{ $student->getFirstMediaUrl('best-student', 'avatar') }}"
                                        alt="">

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
                    @foreach ($facts as $fact)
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
        <section class="ttm-row blog-section clearfix ">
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
                                        <img class="img-fluid" src="{{ $event->image_url }}" alt="">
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

    </div>
    <!--site-main end-->

</x-website-layout>
