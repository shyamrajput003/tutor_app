<!DOCTYPE html>
<html lang="en">
  
<!-- Mirrored from school.pixelstrap.net/zono/template/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 19 May 2025 20:41:35 GMT -->
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Zono admin is super flexible, powerful, clean &amp; modern responsive bootstrap 5 admin template with unlimited possibilities.">
    <meta name="keywords" content="admin template, Zono admin template, dashboard template, flat admin template, responsive admin template, web app">
    <meta name="author" content="pixelstrap">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('assets/admin/images/favicon.png')}}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('assets/admin/images/favicon.png')}}" type="image/x-icon">
    <title>School/Institute Dashboard</title> 
    @include('school.layouts.links')
    @include('school.layouts.custom_css')
  </head>
  <body> 
    <!-- loader starts-->
    <div class="loader-wrapper">
      <div class="theme-loader">    
        <div class="loader-p"></div>
      </div>
    </div>
    <!-- loader ends-->
    <!-- tap on top starts-->
    <div class="tap-top"><i data-feather="chevrons-up"></i></div>
    <!-- tap on tap ends-->
    <!-- page-wrapper Start   -->
    <div class="page-wrapper compact-wrapper" id="pageWrapper">
        <!-- Header -->
        @include('school.layouts.header')


      <!-- Page body Start -->
      <div class="page-body-wrapper"> 
        
        <!-- Sidebar -->
        @include('school.layouts.menu')

        <!-- BEGIN: Content-->
            @yield('content')
        <!-- END: Content-->
         
        @include('school.layouts.footer')
      </div>
    </div>
        @include('school.layouts.custom_js')
        @include('school.layouts.script')
  </body>

<!-- Mirrored from school.pixelstrap.net/zono/template/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 19 May 2025 20:41:35 GMT -->
</html>