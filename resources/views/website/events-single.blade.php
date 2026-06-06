<x-website-layout>

    <div class="custom-breadcrumb">
        <div class="container">
            <h1 class="custom-breadcrumb__title">Notice Board</h1>
            <div class="custom-breadcrumb__nav" aria-label="breadcrumb">
                <a href="{{ route('index') }}">Home</a>
                <span class="custom-breadcrumb__sep">/</span>
                <span class="custom-breadcrumb__current">Events</span>
            </div>
        </div>
    </div>

    <div class="site-main">
        <section class="ttm-row project-single-section clearfix">
            <div class="container">
                <div class="section-title text-center with-desc clearfix">
                    <div class="title-header">
                        <h2 class="title">{{ $event->title }}</h2>
                    </div>
                </div>
                <!-- row -->
                <div class="row mb-3">
                    <div class="col-lg-6 col-xl-8">
                        <!-- ttm_single_image-wrapper -->
                        <div class="ttm_single_image-wrapper mb-35">
                            <img class="img-fluid border rounded" src="{{ $event->image_url }}"
                                title="single-img-twenty" alt="single-img-twenty">
                        </div><!-- ttm_single_image-wrapper end -->
                    </div>
                    <div class="col-lg-6 col-xl-4">
                        <div class="ttm-pf-single-detail-box mb-35">
                            <div class="ttm-pf-single-title">
                                <h5>Event Info</h5>
                            </div>
                            <p class="text-justify">{{ $event->summary }}</p>
                            <ul class="ttm-pf-detailbox-list">
                                <li><i class="fa fa-calendar"></i><span> Date : </span>{{ $event->event_date }}
                                </li>
                                <li><i class="fa fa-map-marker"></i><span>Location :
                                    </span>{{ $event->event_place }}</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-12 text-justify">
                        <!-- event body -->
                        {!! $event->body !!}
                        <!-- /event body -->
                    </div>
                </div>
                <!-- row end-->

            </div>
        </section>
    </div>

    <br><br><br>
</x-website-layout>
