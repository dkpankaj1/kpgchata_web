<x-website-layout>
    <div class="custom-breadcrumb">
        <div class="container">
            <h1 class="custom-breadcrumb__title">Events & Activity</h1>
            <div class="custom-breadcrumb__nav" aria-label="breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span class="custom-breadcrumb__sep">/</span>
                <span class="custom-breadcrumb__current">Events</span>
            </div>
        </div>
    </div>

    <div class="site-main">
        <section class="ttm-row blog-section clearfix">
            <div class="container">

                <!-- row -->
                <div class="row">
                    <!-- blog-slide -->
                    @if ($events)
                        @foreach ($events as $event)
                            <div class="col-md-4">
                                <div class="featured-imagebox featured-imagebox-blog">
                                    <div class="featured-thumbnail">
                                        <!-- featured-thumbnail -->
                                        <img class="img-fluid" src="{{ $event->image_url }}" alt="">
                                        <div class="ttm-blog-overlay-iconbox">
                                            <a href="{{ route('events.show', $event) }}"><i class="ti ti-plus"></i></a>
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
                            </div>
                        @endforeach
                    @else
                        No Event Found..
                    @endif

                </div><!-- row end -->
            </div>
        </section>
    </div>

    <br><br><br>
</x-website-layout>
