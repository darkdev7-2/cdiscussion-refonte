@extends('layouts.public')

@section('content')
    <!-- Page Header (Optional) -->
    @if (isset($header))
        <div class="page-header" style="background: url({{ asset('assets/img/banner1.jpg') }});">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="breadcrumb-wrapper">
                            <h2 class="product-title">{{ $header }}</h2>
                            <ol class="breadcrumb">
                                <li><a href="{{ url('/') }}"><i class="ti-home"></i> Accueil</a></li>
                                <li class="current">{{ strip_tags($header) }}</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <div class="container" style="padding-top: 40px; padding-bottom: 40px;">
        <!-- Alerts -->
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        {{ $slot }}
    </div>
@endsection