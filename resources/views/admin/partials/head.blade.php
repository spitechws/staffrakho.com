<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Dashboard | JobBoard') }}</title>

    <!--====== Favicon Icon ======-->
    <link rel="shortcut icon" href="{{ asset('common/images/logo.jpeg') }}" type="image/png">
    <!--====== Google Fonts ======-->
    <link href="https://fonts.googleapis.com/css?family=Nunito&display=swap" rel="stylesheet">

    <!--====== Material Icons ======-->
    <link rel="stylesheet" href="{{ asset('backend/assets/iconfont/material-icons.css') }}">

    <!-- dataTables.bootstrap4.min css-->
    <link href="{{ asset('backend/assets/css/dataTables.bootstrap4.min.css') }}" rel="stylesheet" media="screen">

    <!-- Chart.min css-->
    <link href="{{ asset('backend/assets/css/Chart.min.css') }}" rel="stylesheet" media="screen">

    <!-- animate css-->
    <link href="{{ asset('backend/assets/css/animate.css') }}" rel="stylesheet" media="screen">

    <!--====== Bootstrap css ======-->
    <link rel="stylesheet" href="{{ asset('backend/assets/css/bootstrap.min.css') }}">

    <!--====== Style css ======-->
    <link rel="stylesheet" href="{{ asset('backend/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/css/sidebar.css') }}">
    <!--====== Responsive css ======-->
    <link rel="stylesheet" href="{{ asset('backend/assets/css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('common/css/common.css') }}">

    <!--====== CkEditors js ======-->
    <script src="{{ asset('common/js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('common/ckeditor/ckeditor.js') }}"></script>
    <!-- Scripts -->
    <script>
        const BASR_URL = "{{url('/')}}";
        window.Laravel = {!! json_encode([
            'csrfToken' => csrf_token(),
        ]) !!};
    </script>

</head>

<body>
    <!-- Prealoder -->
    <div class="spinner_body">
        <div class="spinner"></div>
    </div>

    <!-- Prealoder -->
