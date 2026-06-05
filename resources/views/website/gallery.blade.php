<x-website-layout>
    @section('page-css')
    <!-- lightbox gallery -->
    <link rel="stylesheet" type="text/css" href="{{asset('website/lightbox/dist/css/lightgallery-bundle.min.css')}}">
    <!-- justify image gallery -->
    <link rel="stylesheet" type="text/css" href="{{asset('website/justifyGallery/dist/css/justifiedGallery.min.css')}}">
    <!-- lightbox css -->
    <style>
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            grid-gap: 30px;
            align-items: stretch;
        }

        .grid img {
            border: 1px solid #ccc;
            box-shadow: 2px 2px 6px 0px rgba(0, 0, 0, 0.3);
            max-width: 100%;
        }
    </style>
    <!-- end lightbox css -->
    @endsection
    <div class="ttm-page-title-row">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="title-box text-left">
                        <div class="page-title-heading">
                            <h1 class="title">Gallery</h1>
                        </div><!-- /.page-title-captions -->
                        <div class="breadcrumb-wrapper">
                            <span>
                                <a title="Homepage" href="{{route('index')}}"><i class="ti ti-home"></i>&nbsp;&nbsp;Home</a>
                            </span>
                            <span class="ttm-bread-sep">&nbsp; : : &nbsp;</span>
                            <span>Gallery</span>
                        </div>
                    </div>
                </div><!-- /.col-md-12 -->
            </div><!-- /.row -->
        </div><!-- /.container -->
    </div>

    <div class="site-main">
        <section class="ttm-row blog-section clearfix">
            <div class="container">
                <h4>About This Gallery : </h4>
                <p>{{$gallery->description}}</p>
                <section class="project-single-section clearfix">
                    <div class="container">
                        <!-- IMAGE GALLERY -->
                        <div class="container py-4">
                            <div id="lightgallery">
                                @foreach($gallery->images as $image)
                                <a href="{{$image->getFirstMediaUrl('image-gallery','image-gallery')}}">
                                    <img alt="img1" src="{{$image->getFirstMediaUrl('image-gallery','preview')}}" />
                                </a>
                                @endforeach
                            </div>
                        </div>

                        <!-- END IMAGE GALLERY -->
                    </div>
                </section>

            </div>
        </section>
    </div>

    <br><br><br>

    @section('page-script')
    <!-- lightbox gallery -->
    <script src="{{asset('website/lightbox/dist/lightgallery.min.js')}}"></script>
    <!-- lightgallery plugins -->
    <script src="{{asset('website/lightbox/dist/plugins/thumbnail/lg-thumbnail.min.js')}}"></script>
    <script src="{{asset('website/lightbox/dist/plugins/zoom/lg-zoom.min.js')}}"></script>
    <!-- justify image gallery -->
    <script src="{{asset('website/justifyGallery/dist/js/jquery.justifiedGallery.min.js')}}"></script>
    <!-- lightbox init script -->
    <script type="text/javascript">
        $('#lightgallery').justifiedGallery({
            margins: 5,
            captions: false
        });
        lightGallery(document.getElementById('lightgallery'), {
            plugins: [lgZoom, lgThumbnail],
            speed: 500,
            animateThumb: false,
            zoomFromOrigin: false,
            allowMediaOverlap: true,
            toggleThumb: true,
        });
    </script>
    <!-- end lightbox init script -->
    @endsection
</x-website-layout>