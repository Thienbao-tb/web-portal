<!-- resources\views\layouts\head-css.blade.php -->
<!-- Global stylesheets -->

{{-- Link dưới bị 404 --}}
{{-- <link href="{{ URL::asset('assets/fonts/inter/inter.css') }}" rel="stylesheet" type="text/css"> --}}
<link href="{{ URL::asset('assets/icons/phosphor/styles.min.css') }}" rel="stylesheet" type="text/css">
<link href="{{ URL::asset('assets/css/all.min.css') }}" id="stylesheet" rel="stylesheet" type="text/css">
<link href="{{ URL::asset('assets/css/ui/typography.css') }}" rel="stylesheet">
<link href="{{ URL::asset('assets/css/sweetalert2.min.css') }}" id="stylesheet1" rel="stylesheet" type="text/css">

<link href="{{ URL::asset('assets/css/ui/jquery-ui.min.css') }}" rel="stylesheet" type="text/css">


<link href="{{ URL::asset('assets/css/datatables/dataTables.min.css') }}" rel="stylesheet">
<link href="{{ URL::asset('assets/css/datatables/dataTables.bootstrap5.min.css') }}" rel="stylesheet">

<link href="{{ URL::asset('assets/css/aos.css') }}" rel="stylesheet">


<!-- /global stylesheets -->
@yield('css')

<!-- Core JS files -->
<script src="{{ URL::asset('assets/js/jquery/jquery.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.min.js"></script>
<script src="{{ URL::asset('assets/demo/demo_configurator.js') }}"></script>
<script src="{{ URL::asset('assets/js/bootstrap/bootstrap.bundle.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ URL::asset('assets/js/ui/jquery-ui.min.js') }}"></script>
<script src="{{ URL::asset('assets/js/datatables/dataTables.min.js') }}"></script>
<script src="{{ URL::asset('assets/js/datatables/dataTables.bootstrap5.min.js') }}"></script>
<!-- /core JS files -->
<script src="{{ URL::asset('assets/js/vendor/forms/selects/select2.min.js') }}"></script>
<script src="{{ URL::asset('assets/js/vendor/forms/selects/bootstrap_multiselect.js') }}"></script>
<script src="{{ URL::asset('assets/js/vendor/ui/moment/moment.min.js') }}"></script>
<script src="{{ URL::asset('assets/js/vendor/pickers/daterangepicker.js') }}"></script>
<script src="https://kit.fontawesome.com/c6ccf656ee.js" crossorigin="anonymous"></script>
<script src="{{ URL::asset('assets/js/aos.js') }}"></script>
@yield('center-scripts')

<!-- Theme JS files -->
<script src="{{ URL::asset('assets/js/app.js') }}"></script>
<!-- /theme JS files -->
