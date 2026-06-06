<x-app-layout>
    @section('page-title', 'Dashboard')
    @section('page-slug', 'Welcome To Dashboard.')

    <div class="row">
        <div class="col-md-6 col-lg-3">
            <div class="widget-small primary coloured-icon"><i class="icon fa fa-users fa-3x"></i>
                <div class="info">
                    <h4>Users</h4>
                    <p><b>{{ App\Models\User::count() }}</b></p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="widget-small info coloured-icon"><i class="icon fa fa-bullhorn fa-3x"></i>
                <div class="info">
                    <h4>Notice Board</h4>
                    <p><b>{{ App\Models\NoticeBoard::count() }}</b></p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="widget-small warning coloured-icon"><i class="icon fa fa-calendar fa-3x"></i>
                <div class="info">
                    <h4>Events</h4>
                    <p><b>{{ App\Models\Event::count() }}</b></p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="widget-small danger coloured-icon"><i class="icon fa fa-star fa-3x"></i>
                <div class="info">
                    <h4>Testimonials</h4>
                    <p><b>{{ App\Models\Testimonial::count() }}</b></p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 col-lg-3">
            <div class="widget-small success coloured-icon"><i class="icon fa fa-image fa-3x"></i>
                <div class="info">
                    <h4>Gallery</h4>
                    <p><b>{{ App\Models\Gallery::count() }}</b></p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="widget-small primary coloured-icon"><i class="icon fa fa-trophy fa-3x"></i>
                <div class="info">
                    <h4>Best Students</h4>
                    <p><b>{{ App\Models\BestStudent::count() }}</b></p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="widget-small info coloured-icon"><i class="icon fa fa-graduation-cap fa-3x"></i>
                <div class="info">
                    <h4>Registrations</h4>
                    <p><b>{{ App\Models\StudentRegistration::count() }}</b></p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="widget-small warning coloured-icon"><i class="icon fa fa-check-square fa-3x"></i>
                <div class="info">
                    <h4>Facts</h4>
                    <p><b>{{ App\Models\Fact::count() }}</b></p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 col-lg-3">
            <div class="widget-small danger coloured-icon"><i class="icon fa fa-sliders fa-3x"></i>
                <div class="info">
                    <h4>Image Sliders</h4>
                    <p><b>{{ App\Models\ImageSlider::count() }}</b></p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="widget-small success coloured-icon"><i class="icon fa fa-photo fa-3x"></i>
                <div class="info">
                    <h4>Gallery Images</h4>
                    <p><b>{{ App\Models\GalleryImages::count() }}</b></p>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="widget-small warning coloured-icon"><i class="icon fa fa-envelope fa-3x"></i>
                <div class="info">
                    <h4>Contact Msgs</h4>
                    <p><b>{{ App\Models\ContectUs::count() }}</b></p>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
