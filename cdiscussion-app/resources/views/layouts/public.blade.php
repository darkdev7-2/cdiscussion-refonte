<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="content-type" content="text/html; charset=utf-8">
    <meta name="author" content="cDiscussion.com">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'cDiscussion.com') }} - Première plateforme d'offres d'emploi en Afrique de l'Ouest
    </title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/favicon.ico') }}">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/css/jasny-bootstrap.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-select.min.css') }}" type="text/css">
    <!-- Material CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/material-kit.css') }}" type="text/css">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="{{ asset('assets/fonts/font-awesome.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('assets/fonts/themify-icons.css') }}">

    <!-- Animate CSS -->
    <link rel="stylesheet" href="{{ asset('assets/extras/animate.css') }}" type="text/css">
    <!-- Rev Slider CSS -->
    <link rel="stylesheet" href="{{ asset('assets/extras/settings.css') }}" type="text/css">
    <!-- Slicknav js -->
    <link rel="stylesheet" href="{{ asset('assets/css/slicknav.css') }}" type="text/css">
    <!-- Main Styles -->
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}" type="text/css">
    <!-- Responsive CSS Styles -->
    <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}" type="text/css">

    <!-- Custom/Legacy Extra CSS -->
    <style>
        .logo span {
            font-size: 30px;
        }

        .logo .c {
            color: rgb(153, 153, 153);
        }

        .logo .discussion {
            color: #337ab7;
        }

        .logo .com {
            color: rgb(153, 153, 153);
        }
    </style>
    @stack('styles')
</head>

<body>
    <!-- Header Section Start -->
    <div class="header">
        <nav class="navbar navbar-default main-navigation" role="navigation">
            <div class="container">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <a class="navbar-brand logo" href="{{ url('/') }}">
                        <span class="c">c</span><span class="discussion">Discussion</span><span class="com">.com</span>
                    </a>
                </div>

                <div class="collapse navbar-collapse" id="navbar">
                    <ul class="nav navbar-nav">
                        <li><a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Accueil</a></li>
                        <li class="dropdown">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">Vos espaces <i
                                    class="fa fa-angle-down"></i></a>
                            <ul class="dropdown-menu">
                                <li><a href="{{ route('candidate.dashboard') }}">Candidats</a></li>
                                <li><a href="{{ route('recruiter.dashboard') }}">Recruteurs</a></li>
                            </ul>
                        </li>
                        <li><a href="{{ route('jobs.index') }}"
                                class="{{ request()->routeIs('jobs.*') ? 'active' : '' }}">Offres d'emploi</a></li>
                        <li><a href="{{ route('forum.index') }}"
                                class="{{ request()->routeIs('forum.*') ? 'active' : '' }}">Forum</a></li>
                        <li><a href="{{ route('articles.index') }}"
                                class="{{ request()->routeIs('articles.*') ? 'active' : '' }}">Blog</a></li>
                    </ul>

                    <ul class="nav navbar-nav navbar-right float-right">
                        @auth
                            <li class="dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                    <i class="fa fa-user-circle" style="font-size: 20px;"></i> {{ Auth::user()->name }} <i
                                        class="fa fa-angle-down"></i>
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a href="{{ route('dashboard') }}">Mon Tableau de bord</a></li>
                                    <li><a href="{{ route('profile.edit') }}">Mon Profil</a></li>
                                    <li><a href="{{ route('chat.index') }}">Messagerie</a></li>
                                    <li class="divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <a href="{{ route('logout') }}"
                                                onclick="event.preventDefault(); this.closest('form').submit();">
                                                Déconnexion
                                            </a>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        @else
                            <li class="right"><a href="{{ route('login') }}"><i class="fa fa-lock"></i> Se Connecter /
                                    S'inscrire</a></li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>
    </div>
    <!-- Header Section End -->

    <!-- Main Content -->
    @yield('content')

    <!-- Footer Section Start -->
    <footer>
        <!-- Footer Area Start -->
        <section class="footer-Content">
            <div class="container">
                <div class="row">
                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <div class="widget">
                            <h3 class="block-title">
                                <a href="{{ url('/') }}">
                                    <span style="color: rgb(153, 153, 153); font-size: 20px;">c</span><span
                                        style="color:#337ab7; font-size: 20px;">Discussion</span><span
                                        style="color: rgb(153, 153, 153); font-size: 20px;">.com</span>
                                </a>
                            </h3>
                            <div class="textwidget">
                                <p>Première plateforme d'offres d'emploi en Afrique de l'Ouest.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <div class="widget">
                            <h3 class="block-title">Contacts</h3>
                            <ul class="menu">
                                <li><a href="#">Email : contact@cdiscussion.com</a></li>
                                <li>
                                    <p>+229 61 70 14 46 (Bénin)</p>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <div class="widget">
                            <h3 class="block-title">Liens Utiles</h3>
                            <ul class="menu">
                                <li><a href="{{ route('jobs.index') }}">Offres d'emploi</a></li>
                                <li><a href="{{ route('forum.index') }}">Forum de discussion</a></li>
                                <li><a href="{{ route('articles.index') }}">Blog & Conseils</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 col-xs-12">
                        <div class="widget">
                            <h3 class="block-title">Newsletter</h3>
                            <form method="POST" action="{{ route('newsletter.subscribe') }}" class="text-left">
                                @csrf
                                <div class="form-group">
                                    <input type="email" name="email" class="form-control" placeholder="Votre email"
                                        required>
                                </div>
                                <button type="submit" class="btn btn-common btn-sm">S'abonner</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Footer area End -->

        <!-- Copyright Start  -->
        <div id="copyright">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="site-info text-center">
                            <p>&copy; {{ date('Y') }} - cDiscussion.com</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Copyright End -->
    </footer>
    <!-- Footer Section End -->

    <!-- Go To Top Link -->
    <a href="#" class="back-to-top">
        <i class="ti-arrow-up"></i>
    </a>

    <!-- Main JS -->
    <script type="text/javascript" src="{{ asset('assets/js/jquery-min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/material.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/material-kit.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/jquery.parallax.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/owl.carousel.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/jquery.slicknav.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/main.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/jquery.counterup.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/waypoints.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/bootstrap-select.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/form-validator.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('assets/js/contact-form-script.js') }}"></script>

    @stack('scripts')
</body>

</html>