<!DOCTYPE html>
<html lang="en">
<!-- BEGIN HEAD -->


<!-- Mirrored from radixtouch.in/templates/admin/smart/source/light/add_student.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 21 Jan 2020 20:05:53 GMT -->
<head>
	<meta charset="utf-8" />
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta content="width=device-width, initial-scale=1" name="viewport" />
	<meta name="description" content="Responsive Admin Template" />
	<meta name="author" content="SmartUniversity" />
	<title>Smart University | Bootstrap Responsive Admin Template</title>
	<!-- google font -->
	  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	 <link href="{{ asset('assets/plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/summernote/summernote.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/material/material.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/material_style.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/pages/inbox.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/theme/light/theme_style.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/plugins.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/theme/light/style.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/responsive.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/theme/light/theme-color.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/fonts/simple-line-icons/simple-line-icons.min.css') }}" rel="stylesheet" type="text/css" />
	  <link href="{{ asset('assets/fonts/font-awesome/css/font-awesome.min.css') }}" rel="stylesheet" type="text/css" />
	  <link href="{{ asset('assets/fonts/material-design-icons/material-icon.css') }}" rel="stylesheet" type="text/css" />
   <link href="{{ asset('assets/plugins/dropzone/dropzone.css') }}" rel="stylesheet" type="text/css" />
	  <link href="{{ asset('assets/plugins/material-datetimepicker/bootstrap-material-datetimepicker.css') }}" rel="stylesheet" type="text/css" />
</head>
<!-- END HEAD -->

<body
	class="page-header-fixed sidemenu-closed-hidelogo page-content-white page-md header-white white-sidebar-color logo-indigo">
	<div class="page-wrapper">
	
		<!-- start page container -->
		<div class="page-container">
		
         {-- header --}
        @include("layouts.header")

          {-- sidebar --}
        @include("layouts.sidebar")


       @yield("content")
       


      {-- footer --}
        @include("layouts.footer")

	      
			 
					 
		</div>
		<!-- end page container -->
		
	</div>
	<script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('assets/plugins/popper/popper.js') }}"></script>
<script src="{{ asset('assets/plugins/jquery-blockui/jquery.blockui.min.js') }}"></script>
<script src="{{ asset('assets/plugins/jquery-slimscroll/jquery.slimscroll.js') }}"></script>
<script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/plugins/bootstrap-switch/js/bootstrap-switch.min.js') }}"></script>
<script src="{{ asset('assets/plugins/sparkline/jquery.sparkline.js') }}"></script>
<script src="{{ asset('assets/js/pages/sparkline/sparkline-data.js') }}"></script>
<script src="{{ asset('assets/js/app.js') }}"></script>
<script src="{{ asset('assets/js/layout.js') }}"></script>
<script src="{{ asset('assets/js/theme-color.js') }}"></script>
<script src="{{ asset('assets/plugins/material/material.min.js') }}"></script>
<script src="{{ asset('assets/plugins/chart-js/Chart.bundle.js') }}"></script>
<script src="{{ asset('assets/plugins/chart-js/utils.js') }}"></script>
<script src="{{ asset('assets/js/pages/chart/chartjs/home-data.js') }}"></script>
<script src="{{ asset('assets/plugins/summernote/summernote.js') }}"></script>
<script src="{{ asset('assets/js/pages/summernote/summernote-data.js') }}"></script>
<script src="{{ asset('assets/plugins/material-datetimepicker/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('assets/plugins/material-datetimepicker/bootstrap-material-datetimepicker.js') }}"></script>
<script src="{{ asset('assets/plugins/material-datetimepicker/datetimepicker.js') }}"></script>
<script src="{{ asset('assets/plugins/dropzone/dropzone-call.js') }}"></script>
<script src="{{ asset('assets/plugins/dropzone/dropzone.js') }}"></script>
<script src="{{ asset('assets/js/pages/material-select/getmdl-select.js') }}"></script>

 
</body>


<!-- Mirrored from radixtouch.in/templates/admin/smart/source/light/add_student.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 21 Jan 2020 20:05:53 GMT -->
</html>