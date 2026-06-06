<li>
    <a class="app-menu__item" href="{{ route('admin.dashboard') }}">
        <i class="app-menu__icon fa fa-dashboard"></i>
        <span class="app-menu__label">Dashboard</span>
    </a>
</li>
{{-- <li>
    <a class="app-menu__item" href="{{ route('admin.registration.index') }}">
        <i class="app-menu__icon fa fa-users"></i>
        <span class="app-menu__label">Admission Registration</span>
    </a>
</li> --}}
<li>
    <a class="app-menu__item" href="{{ route('admin.notice.index') }}">
        <i class="app-menu__icon fa fa-bullhorn"></i>
        <span class="app-menu__label">Notice Board</span>
    </a>
</li>
<li>
    <a class="app-menu__item" href="{{ route('admin.mandatory-disclosures.index') }}">
        <i class="app-menu__icon fa fa-shield"></i>
        <span class="app-menu__label">Mandatory Disclosures</span>
    </a>
</li>
<li>
    <a class="app-menu__item" href="{{ route('admin.event.index') }}">
        <i class="app-menu__icon fa fa-calendar-check-o"></i>
        <span class="app-menu__label">Event Manager</span>
    </a>
</li>

<li>
    <a class="app-menu__item" href="{{ route('admin.image-slider.index') }}">
        <i class="app-menu__icon fa fa-image"></i>
        <span class="app-menu__label">Image Slider</span>
    </a>
</li>

<li class="treeview">
    <a class="app-menu__item" href="#" data-toggle="treeview">
        <i class="app-menu__icon fa fa-desktop"></i>
        <span class="app-menu__label">Homepage Section</span>
        <i class="treeview-indicator fa fa-angle-right"></i>
    </a>
    <ul class="treeview-menu">
        <li>
            <a class="treeview-item" href="{{ route('admin.homepage-intro.edit') }}">
                <i class="icon fa fa-circle-o"></i> Homepage Intro
            </a>
        </li>
        {{-- <li>
            <a class="treeview-item" href="{{ route('admin.best-student.index') }}">
                <i class="icon fa fa-circle-o"></i> Our Best Student
            </a>
        </li> --}}
        <li>
            <a class="treeview-item" href="{{ route('admin.facts.index') }}">
                <i class="icon fa fa-circle-o"></i> Fact
            </a>
        </li>
        <li>
            <a class="treeview-item" href="{{ route('admin.site-highlights.edit') }}">
                <i class="icon fa fa-circle-o"></i> Highlights
            </a>
        </li>
    </ul>
</li>

<li class="treeview">
    <a class="app-menu__item" href="#" data-toggle="treeview">
        <i class="app-menu__icon fa fa-users"></i>
        <span class="app-menu__label">Administration</span>
        <i class="treeview-indicator fa fa-angle-right"></i>
    </a>
    <ul class="treeview-menu">
        <li>
            <a class="treeview-item" href="{{ route('admin.administration.chairman.edit') }}">
                <i class="icon fa fa-circle-o"></i> Chairman
            </a>
        </li>
        <li>
            <a class="treeview-item" href="{{ route('admin.administration.director.edit') }}">
                <i class="icon fa fa-circle-o"></i> Director
            </a>
        </li>
        <li>
            <a class="treeview-item" href="{{ route('admin.administration.principal.edit') }}">
                <i class="icon fa fa-circle-o"></i> Principal
            </a>
        </li>
    </ul>
</li>

<li class="treeview">
    <a class="app-menu__item" href="#" data-toggle="treeview">
        <i class="app-menu__icon fa fa-address-card"></i>
        <span class="app-menu__label">About page Section</span>
        <i class="treeview-indicator fa fa-angle-right"></i>
    </a>
    <ul class="treeview-menu">
        <li>
            <a class="treeview-item" href="{{ route('admin.about-us.edit') }}">
                <i class="icon fa fa-circle-o"></i> About Us
            </a>
        </li>
        <li>
            <a class="treeview-item" href="{{ route('admin.testimonial.index') }}">
                <i class="icon fa fa-circle-o"></i> Testimonial
            </a>
        </li>
    </ul>
</li>

<li class="treeview">
    <a class="app-menu__item" href="#" data-toggle="treeview">
        <i class="app-menu__icon fa fa-photo"></i>
        <span class="app-menu__label">Image Gallery</span>
        <i class="treeview-indicator fa fa-angle-right"></i>
    </a>
    <ul class="treeview-menu">
        <li>
            <a class="treeview-item" href="{{ route('admin.gallery.index') }}">
                <i class="icon fa fa-circle-o"></i> Gallery
            </a>
        </li>
        <li>
            <a class="treeview-item" href="{{ route('admin.gallery-images.index') }}">
                <i class="icon fa fa-circle-o"></i> Images
            </a>
        </li>
    </ul>
</li>

<li class="treeview">
    <a class="app-menu__item" href="#" data-toggle="treeview">
        <i class="app-menu__icon fa fa-university"></i>
        <span class="app-menu__label">Academy Section</span>
        <i class="treeview-indicator fa fa-angle-right"></i>
    </a>
    <ul class="treeview-menu">
        <li>
            <a class="treeview-item" href="{{ route('admin.academy.calendar.edit') }}">
                <i class="icon fa fa-circle-o"></i> Calendar
            </a>
        </li>
        <li>
            <a class="treeview-item" href="{{ route('admin.academy.faculty.edit') }}">
                <i class="icon fa fa-circle-o"></i> Faculty
            </a>
        </li>
        <li>
            <a class="treeview-item" href="{{ route('admin.academy.rule.edit') }}">
                <i class="icon fa fa-circle-o"></i> Academy Rule
            </a>
        </li>
        <li>
            <a class="treeview-item" href="{{ route('admin.academy.facility.edit') }}">
                <i class="icon fa fa-circle-o"></i> Facility
            </a>
        </li>
    </ul>
</li>

<li class="treeview">
    <a class="app-menu__item" href="#" data-toggle="treeview">
        <i class="app-menu__icon fa fa-graduation-cap"></i>
        <span class="app-menu__label">Admission Section</span>
        <i class="treeview-indicator fa fa-angle-right"></i>
    </a>
    <ul class="treeview-menu">
        <li>
            <a class="treeview-item" href="{{ route('admin.admission.process.edit') }}">
                <i class="icon fa fa-circle-o"></i> Process
            </a>
        </li>
        <li>
            <a class="treeview-item" href="{{ route('admin.admission.instruction.edit') }}">
                <i class="icon fa fa-circle-o"></i> Student Instruction
            </a>
        </li>
    </ul>
</li>

<li>
    <a class="app-menu__item" href="{{ route('admin.query') }}">
        <i class="app-menu__icon fa fa-comments"></i>
        <span class="app-menu__label">User Query</span>
    </a>
</li>

<li>
    <a class="app-menu__item" href="{{ route('admin.setting.edit') }}">
        <i class="app-menu__icon fa fa-gear"></i>
        <span class="app-menu__label">Setting</span>
    </a>
</li>

<li class="treeview">
    <a class="app-menu__item" href="#" data-toggle="treeview">
        <i class="app-menu__icon fa fa-user-plus"></i>
        <span class="app-menu__label">{{ __('User Management') }}</span>
        <i class="treeview-indicator fa fa-angle-right"></i>
    </a>
    <ul class="treeview-menu">
        {{-- <li>
            <a class="treeview-item" href="{{ route('admin.permission.index') }}">
                <i class="icon fa fa-circle-o"></i> {{ __('Permissions') }}
            </a>
        </li>
        <li>
            <a class="treeview-item" href="{{ route('admin.roles.index') }}">
                <i class="icon fa fa-circle-o"></i> {{ __('Roles') }}
            </a>
        </li> --}}
        <li>
            <a class="treeview-item" href="{{ route('admin.user.index') }}">
                <i class="icon fa fa-circle-o"></i> {{ __('Users') }}
            </a>
        </li>
    </ul>
</li>
