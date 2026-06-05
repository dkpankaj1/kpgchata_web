<x-website-layout>
    <div class="ttm-page-title-row">
    <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="title-box text-left">
                        <div class="page-title-heading">
                            <h1 class="title">Faculty</h1>
                        </div><!-- /.page-title-captions -->
                        <div class="breadcrumb-wrapper">
                            <span>
                                <a title="Homepage" href="{{route('index')}}"><i class="ti ti-home"></i>&nbsp;&nbsp;Home</a>
                            </span>
                            <span class="ttm-bread-sep">&nbsp; : : &nbsp;</span>
                            <span>{{__('faculty')}}</span>
                        </div>
                    </div>
                </div><!-- /.col-md-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </div>

    <!--site-main start-->
    <div class="site-main">

        <!-- team-details-section -->
        <section class="ttm-row team-details-section clearfix">
            <div class="container">
                <div class="row"><!-- row -->
                    <div class="col-lg-4">
                        <div class="ttm-featured-wrapper">
                            <div class="featured-thumbnail text-center">
                                <img class="img-fluid" src="{{$faculty->getFirstMediaUrl('profile','profile')}}" alt="image">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="ttm-team-member-content shadow-box res-991-mt-30">
                            <div class="ttm-team-member-single-list">
                                <h2 class="ttm-team-member-single-title">{{$faculty->name}}</h2>
                                <span class="ttm-team-member-single-position">{{$faculty->designation}}</span>
                                {!! $faculty->bio !!}
                                <!-- separator -->
                                <div class="separator">
                                    <div class="sep-line mt-25 mb-25"></div>
                                </div>
                                <!-- separator -->
                                <div class="ttm-team-data">
                                    <div class="ttm-team-details-wrapper">
                                        <ul class="ttm-team-details-list clearfix">
                                            <li>
                                                <div class="ttm-team-list-title"><i class="fa fa-phone"></i> Phone :</div>
                                                <div class="ttm-team-list-value"><a href="tel:{{$faculty->phone}}" tabindex="0">{{$faculty->phone}}</a></div>
                                            </li>
                                            <li>
                                                <div class="ttm-team-list-title"><i class="ti ti-email"></i> Email :</div>
                                                <div class="ttm-team-list-value"><a href="mailto:{{$faculty->email}}">{{$faculty->email}}</a></div>
                                            </li>
                                            <li>
                                                <div class="ttm-team-list-title"><i class="ti ti-time"></i> Experience :</div>
                                                <div class="ttm-team-list-value">{{$faculty->email}}</div>
                                            </li>
                                            <li>
                                                <div class="ttm-team-list-title"><i class="ti ti-calendar"></i> Since :</div>
                                                <div class="ttm-team-list-value">{{$faculty->since}}</div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <!-- separator -->
                                <div class="separator">
                                    <div class="sep-line mt-15 mb-25"></div>
                                </div>
                                <!-- separator -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- team-details-section end -->

    </div>
    <!--site-main end-->

    <br><br><br>
</x-website-layout>