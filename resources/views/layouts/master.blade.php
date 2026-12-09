<!doctype html>
<html lang="en">
<!--begin::Head-->
<head>
    @include('layouts.head')
</head>
<!--end::Head-->
<!--begin::Body-->
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<!--begin::App Wrapper-->
<div class="app-wrapper">
    <!--begin::Header-->
    @include('layouts.header')
    <!--end::Header-->
    <!--begin::Sidebar-->
    @include('layouts.sidebar')
    <!--end::Sidebar-->
    @yield('wrapper')
    <!--begin::Footer-->
    @include('layouts.footer')
    <!--end::Footer-->
</div>
<!--end::App Wrapper-->
<!--begin::Script-->
@include('layouts.script')
<!--end::Script-->
</body>
<!--end::Body-->
</html>
