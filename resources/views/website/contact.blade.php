<x-website-layout>
    <div class="ttm-page-title-row">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="title-box text-left">
                        <div class="page-title-heading">
                            <h1 class="title">Contact</h1>
                        </div>
                        <!-- /.page-title-captions -->
                        <div class="breadcrumb-wrapper">
                            <span>
                                <a title="Homepage" href="{{route('index')}}"><i class="ti ti-home"></i>&nbsp;&nbsp;Home</a>
                            </span>
                            <span class="ttm-bread-sep">&nbsp; : : &nbsp;</span>
                            <span>Contact</span>
                        </div>
                    </div>
                </div>
                <!-- /.col-md-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </div>

    <div class="site-main">
        <section class="ttm-row zero-padding-section clearfix">
            <div class="container">
                <div class="row no-gutters">
                    <!-- row -->
                    <div class="col-lg-5">
                        <div class="spacing-9">
                            <!-- section title -->
                            <div class="section-title with-desc clearfix">
                                <div class="title-header">
                                    <h5>Come Visit Us At</h5>
                                    <h2 class="title">Our Address</h2>
                                </div>
                            </div><!-- section title end -->
                            <div class="row">
                                <div class="col-12">
                                    <!-- featured-icon-box -->
                                    <div class="featured-icon-box style2 left-icon icon-align-top">
                                        <div class="featured-icon">
                                            <!-- featured-icon -->
                                            <div class="ttm-icon ttm-icon_element-bgcolor-skincolor ttm-icon_element-size-md ttm-icon_element-style-round">
                                                <i class="fa fa-map-marker"></i>
                                            </div>
                                        </div>
                                        <div class="featured-content">
                                            <div class="featured-title">
                                                <!-- featured title -->
                                                <h5>Office Address</h5>
                                            </div>
                                            <div class="featured-desc">
                                                <!-- featured desc -->
                                                {!! App\Models\GeneralSetting::select('body')->where('slug','office-address')->first()->body!!}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- separator -->
                            <div class="separator">
                                <div class="sep-line mt-25 mb-25"></div>
                            </div>
                            <!-- separator -->
                            <div class="row">
                                <div class="col-12">
                                    <!-- featured-icon-box -->
                                    <div class="featured-icon-box style2 left-icon icon-align-top">
                                        <div class="featured-icon">
                                            <!-- featured-icon -->
                                            <div class="ttm-icon ttm-icon_element-bgcolor-skincolor ttm-icon_element-size-md ttm-icon_element-style-round">
                                                <i class="fa fa-phone"></i>
                                            </div>
                                        </div>
                                        <div class="featured-content">
                                            <div class="featured-title">
                                                <!-- featured title -->
                                                <h5>Our Phone Number</h5>
                                            </div>
                                            <div class="featured-desc">
                                                <!-- featured desc -->
                                                {!! App\Models\GeneralSetting::select('body')->where('slug','our-phone-number')->first()->body!!}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- separator -->
                            <div class="separator">
                                <div class="sep-line mt-25 mb-25"></div>
                            </div>
                            <!-- separator -->
                            <div class="row">
                                <div class="col-12">
                                    <!-- featured-icon-box -->
                                    <div class="featured-icon-box style2 left-icon icon-align-top">
                                        <div class="featured-icon">
                                            <!-- featured-icon -->
                                            <div class="ttm-icon ttm-icon_element-bgcolor-skincolor ttm-icon_element-size-md ttm-icon_element-style-round">
                                                <i class="ti ti-email"></i>
                                            </div>
                                        </div>
                                        <div class="featured-content">
                                            <div class="featured-title">
                                                <!-- featured title -->
                                                <h5>Our Email</h5>
                                            </div>
                                            <div class="featured-desc">
                                                <!-- featured desc -->
                                                {!! App\Models\GeneralSetting::select('body')->where('slug','our-email')->first()->body!!}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="spacing-10 ttm-bgcolor-grey ttm-bg ttm-col-bgcolor-yes ttm-right-span">
                            <div class="ttm-col-wrapper-bg-layer ttm-bg-layer">
                                <div class="ttm-bg-layer-inner"></div>
                            </div>
                            <!-- section title -->
                            <div class="section-title with-desc clearfix">
                                <div class="title-header">
                                    <h5>Send Message</h5>
                                    <h2 class="title">Drop Us A Line</h2>
                                </div>
                            </div><!-- section title end -->
                            <div class="col-12">
                                @if(Session::has('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <strong>Success </strong> {{Session::get('success')}}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                @endif
                                @if(Session::has('error'))
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <strong>Error</strong> {{Session::get('error')}}
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                @endif
                            </div>

                            <form id="ttm-quote-form" class="row ttm-quote-form clearfix" method="post" action="{{route('contect')}}">
                                @csrf
                                <div class="col-sm-6 col-md-6">
                                    <div class="form-group">
                                        <input name="name" type="text" class="form-control bg-white" placeholder="Full Name*" required="required" value="{{old('name')}}">
                                        @error('name')
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="form-group">
                                        <input name="phone" type="text" placeholder="Phone Number*" required="required" class="form-control bg-white" value="{{old('phone')}}">
                                        @error('phone')
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="form-group">
                                        <input name="email" type="email" placeholder="Email Address*" class="form-control bg-white" value="{{old('email')}}">
                                        @error('email')
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-6 col-md-6">
                                    <div class="form-group">
                                        <input name="subject" type="text" placeholder="Subject" required="required" class="form-control bg-white" value="{{old('subject')}}">
                                        @error('subject')
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-sm-12 col-md-12">
                                    <div class="form-group">
                                        <textarea name="msg" rows="5" placeholder="Write A Massage..." required="required" class="form-control bg-white">{{old('msg')}}</textarea>
                                        @error('msg')
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="text-left">
                                        <button type="submit" id="submit" class="ttm-btn ttm-btn-size-md ttm-btn-bgcolor-skincolor" value="">
                                            Submit Quote
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- row end -->
                <!-- row -->
                <div class="row">

                </div><!-- row end-->
            </div>
        </section>
    </div>

    <br><br><br>
</x-website-layout>