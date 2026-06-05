<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta name="description"
        content="Vali is a responsive and free admin theme built with Bootstrap 4, SASS and PUG.js. It's fully customizable and modular.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>
    <!-- Main CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/main.css') }}">
    <!-- Font-icon css-->
    <link rel="stylesheet" type="text/css"
        href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- page style -->
    @yield('page-style')

</head>

<body class="app sidebar-mini">
    <!-- Navbar-->
    <header class="app-header">
        <a class="app-header__logo" href="{{ route('admin.dashboard') }}">
            {{-- <img src="{{ asset('static/techwizi_logo.png') }}" alt="logo" style="height: 25px;"> --}}
            TechWizi Logo
        </a>
        <!-- Sidebar toggle button-->
        <a class="app-sidebar__toggle" href="#" data-toggle="sidebar" aria-label="Hide Sidebar"></a>
        <!-- Navbar Right Menu-->
        <ul class="app-nav">


            <!-- User Menu-->
            <li class="dropdown"><a class="app-nav__item" href="#" data-toggle="dropdown"
                    aria-label="Open Profile Menu"><i class="fa fa-user fa-lg"></i></a>
                <ul class="dropdown-menu settings-menu dropdown-menu-right">
                    <li><a class="dropdown-item" href="{{ route('admin.profile.edit') }}"><i
                                class="fa fa-user fa-lg"></i> Profile</a></li>
                    <!-- logout -->
                    <form method="POST" action="{{ route('logout') }}">
                        <li><a class="dropdown-item" href="{{ route('logout') }}"
                                onclick="event.preventDefault();this.closest('form').submit();"><i
                                    class="fa fa-sign-out fa-lg"></i> Logout</a></li>
                        @csrf
                    </form>
                </ul>
            </li>
        </ul>
    </header>
    <!-- Sidebar menu-->
    <div class="app-sidebar__overlay" data-toggle="sidebar"></div>
    <aside class="app-sidebar">
        <div class="app-sidebar__user">
            <img class="app-sidebar__user-avatar" src="{{ asset('images/user.png') }}" height="30px" width="30px"
                alt="User Image">
            <div>
                @auth
                    <p class="app-sidebar__user-name">{{ Auth::user()->name }}</p>
                    <p class="app-sidebar__user-designation">
                        @foreach (Auth::user()->getRoleNames() as $role)
                            {{ $role }}
                        @endforeach
                    </p>
                @endauth
            </div>
        </div>
        <ul class="app-menu">
            @include('layouts.sidebar')
        </ul>
    </aside>

    <main class="app-content">
        <div class="app-title">
            <div>
                <h1><i class="fa fa-dashboard"></i> @yield('page-title')</h1>
                <p>@yield('page-slug')</p>
            </div>
            <ul class="app-breadcrumb breadcrumb">
                <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
                @foreach (Request::segments() as $segment)
                    <li class="breadcrumb-item"><a href="javascript:void(0)">{{ $segment }}</a></li>
                @endforeach
            </ul>
        </div>

        {{ $slot }}

    </main>
    <!-- Essential javascripts for application to work-->
    <script src="{{ asset('assets/admin/js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/popper.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/main.js') }}"></script>
    <!-- The javascript plugin to display page loading on top-->
    <script src="{{ asset('assets/admin/js/plugins/pace.min.js') }}"></script>

    <!-- Page specific javascripts-->
    <script type="text/javascript" src="{{ asset('assets/admin/js/plugins/bootstrap-notify.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/admin/js/plugins/sweetalert.min.js') }}"></script>


    @if (Session::has('success'))
        <!-- show success notificetion -->
        <script>
            $.notify({
                title: "Success : ",
                message: "{{ Session::get('success') }}",
                icon: 'fa fa-check'
            }, {
                type: "success",
                placement: {
                    from: "top",
                    align: "right"
                },
            });
        </script>
    @endif

    @if (Session::has('error'))
        <!-- show error notificetion -->
        <script>
            $.notify({
                title: "Error : ",
                message: "{{ Session::get('error') }}",
                icon: 'fa fa-times'
            }, {
                type: "danger",
                placement: {
                    from: "top",
                    align: "right"
                },
            });
        </script>
    @endif

    <!-- page script -->
    @yield('page-script')
</body>

</html>
