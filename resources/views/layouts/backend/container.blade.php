<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title>Website Desa</title>

	<!-- Global stylesheets -->
	<link href="{{ URL::asset('backend/assets/fonts/inter/inter.css') }}" rel="stylesheet" type="text/css">
	<link href="{{ URL::asset('backend/assets/icons/phosphor/styles.min.css') }}" rel="stylesheet" type="text/css">
	<link href="{{ URL::asset('backend/assets/css/ltr/all.min.css') }}" id="stylesheet" rel="stylesheet" type="text/css">
	<link href="{{ URL::asset('backend/assets/icons/icomoon/styles.min.css') }}" rel="stylesheet" type="text/css">
	<link href="{{ URL::asset('backend/assets/icons/fontawesome/styles.min.css') }}" rel="stylesheet" type="text/css">
	<link href="{{ URL::asset('backend/assets/icons/material/styles.min.css') }}" rel="stylesheet" type="text/css">
	<!-- /global stylesheets -->

	<!-- Core JS files -->
	<script src="{{ URL::asset('backend/assets/demo/demo_configurator.js') }}"></script>
	<script src="{{ URL::asset('backend/assets/js/bootstrap/bootstrap.bundle.min.js') }}"></script>
	<!-- /core JS files -->

	<!-- Theme JS files -->
	<script src="{{ URL::asset('backend/assets/js/vendor/visualization/d3/d3.min.js') }}"></script>
	<script src="{{ URL::asset('backend/assets/js/vendor/visualization/d3/d3_tooltip.js') }}"></script>

	<script src="{{ URL::asset('backend/assets/js/app.js') }}"></script>
	<script src="{{ URL::asset('backend/assets/demo/pages/dashboard.js') }}"></script>

	<!-- /theme JS files -->

	<!-- Theme JS files -->
	<script src="{{ URL::asset('backend/assets/js/jquery/jquery.min.js') }}"></script>
	<script src="{{ URL::asset('backend/assets/js/vendor/tables/datatables/datatables.min.js') }}"></script>
	<script src="{{ URL::asset('backend/assets/js/vendor/tables/datatables/extensions/buttons.min.js') }}"></script>
	<script src="{{ URL::asset('backend/assets/js/vendor/tables/datatables/extensions/select.min.js') }}"></script>
	<script src="{{ URL::asset('backend/assets/js/vendor/forms/selects/select2.min.js') }}"></script>
	<script src="{{ URL::asset('backend/assets/demo/pages/form_select2.js') }}"></script>
	<script src="{{ URL::asset('backend/assets/js/vendor/tables/datatables/extensions/fixed_columns.min.js') }}"></script>
	<script src="{{ URL::asset('backend/assets/js/vendor/tables/datatables/extensions/responsive.min.js') }}"></script>

	<script src="{{ URL::asset('backend/assets/js/vendor/tables/datatables/extensions/pdfmake/pdfmake.min.js') }}"></script>
	<script src="{{ URL::asset('backend/assets/js/vendor/tables/datatables/extensions/pdfmake/vfs_fonts.min.js') }}"></script>
	<script src="{{ URL::asset('backend/assets/js/vendor/tables/datatables/extensions/buttons.min.js') }}"></script>
	{{-- <script src="{{ URL::asset('backend/assets/demo/pages/datatables_extension_buttons_html5.js') }}"></script> --}}

	<script src="{{ URL::asset('backend/assets/js/vendor/ui/fullcalendar/main.min.js') }}"></script>
	<script src="{{ URL::asset('backend/assets/js/vendor/visualization/echarts/echarts.min.js') }}"></script>

	<script src="{{ URL::asset('backend/assets/demo/charts/echarts/bars/tornado_negative_stack.js') }}"></script>
	<script src="{{ URL::asset('backend/assets/demo/charts/pages/timelines/daily_statistics.js') }}"></script>


</head>

<body>

	<!-- Main navbar -->
	{{-- @include('layouts.backend.navbar') --}}
	<!-- /main navbar -->


	<!-- Page content -->
	<div class="page-content">

		<!-- Main sidebar -->
		{{-- @include('layouts.backend.sidebar') --}}
		<!-- /main sidebar -->


		<!-- Main content -->
		<div class="content-wrapper">

			<!-- Inner content -->
			<div class="content-inner">

				<!-- Breadcrumb header -->
				{{-- @include('layouts.backend.breadcrumb') --}}
				<!-- /Breadcrumb header -->


				<!-- Content area -->
				<div class="content">
                    @yield('content')
				</div>
				<!-- /content area -->


				<!-- Footer -->
				{{-- @include('layouts.backend.footer') --}}
				<!-- /footer -->

			</div>
			<!-- /inner content -->

		</div>
		<!-- /main content -->

	</div>
	<!-- /page content -->
    @yield('scripts')
</body>
</html>