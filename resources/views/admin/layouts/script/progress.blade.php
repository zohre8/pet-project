<script src="{{URL::asset('assets/admin/plugins/progress/jquery-asPieProgress.js')}}"></script>
<script>
    jQuery(function ($) {
        $('.pie_progress').asPieProgress({
            namespace: 'pie_progress'
        });
    })
    $(document).ready(function () {
        $('.pie_progress').asPieProgress('start');
    })
</script>