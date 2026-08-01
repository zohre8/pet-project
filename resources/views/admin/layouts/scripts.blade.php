<script src="{{URL::asset('assets/admin/plugins/moment/moment.js')}}"></script>

<script src="{{URL::asset('assets/admin/plugins/jquery/jquery.min.js')}}"></script>

<script src="{{URL::asset('assets/admin/plugins/bootstrap/popper.min.js')}}"></script>
„
<script src="{{URL::asset('assets/admin/plugins/bootstrap/js/bootstrap.min.js')}}"></script>

<script src="{{URL::asset('assets/admin/plugins/othercharts/jquery.sparkline.min.js')}}"></script>

<script src="{{URL::asset('assets/admin/plugins/circle-progress/circle-progress.min.js')}}"></script>

<script src="{{URL::asset('assets/admin/plugins/sidemenu/sidemenu.js')}}"></script>

<script src="{{URL::asset('assets/admin/plugins/sidebar/sidebar-rtl.js')}}"></script>

<script src="{{URL::asset('assets/admin/plugins/select2/select2.full.min.js')}}"></script>

<script src="{{URL::asset('assets/admin/plugins/selectize/js.js')}}"></script>

<script src="{{URL::asset('assets/admin/plugins/sweetalert2/sweetalert2.min.js')}}"></script>

@if(isset($req))
    <script src="{{URL::asset('assets/admin/plugins/jquery/jquery.validate.min.js')}}"></script>
@endif

@if(isset($tbl))
    @include('admin.layouts.script.tbl')
@endif

@if(isset($date_picker))
    @include('admin.layouts.script.date_picker')
@endif

@if(isset($editor))
    @include('admin.layouts.script.editor')
@endif

@if(isset($file_upload))
    @include('admin.layouts.script.file_upload')
@endif

@if(isset($progress))
    @include('admin.layouts.script.progress')
@endif

@include('admin.layouts.script.custom')

@stack('in_tag_script')

@yield ('in_tag_script')