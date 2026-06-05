<x-website-layout>
    <div class="ttm-page-title-row">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="title-box text-left">
                        <div class="page-title-heading">
                            <h1 class="title">About Us</h1>
                        </div><!-- /.page-title-captions -->
                        <div class="breadcrumb-wrapper">
                            <span>
                                <a title="Homepage" href="{{route('index')}}"><i
                                        class="ti ti-home"></i>&nbsp;&nbsp;Home</a>
                            </span>
                            <span class="ttm-bread-sep">&nbsp; : : &nbsp;</span>
                            <span>{{__('About Us')}}</span>
                        </div>
                    </div>
                </div><!-- /.col-md-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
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
                                    {{$about->heading}}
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
                                <img class="img-fluid" src="{{$about->getFirstMediaUrl('side-image')}}" title="single-img-seven"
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

    <br><br><br>
</x-website-layout>