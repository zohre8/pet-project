<script src="{{ url('assets/admin/editor/laravel-ckeditor/ckeditor.js') }}"></script>
<script src="{{ url('assets/admin/editor/laravel-ckeditor/adapters/jquery.js') }}"></script>
<script type="text/javascript">
    var textareaRtl = {
        filebrowserImageBrowseUrl: '{{ url('filemanager?type=Images') }}',
        filebrowserImageUploadUrl: '{{ url('filemanager/upload?type=Images&_token=') }}',
        filebrowserBrowseUrl: '{{ url('filemanager?type=Files') }}',
        filebrowserUploadUrl: '{{ url('filemanager/upload?type=Files&_token=') }}',
        language: 'fa',

    };
    $('.textarea_rtl').ckeditor(textareaRtl);

    var textareaLtr = {
        filebrowserImageBrowseUrl: '{{ url('filemanager?type=Images') }}',
        filebrowserImageUploadUrl: '{{ url('filemanager/upload?type=Images&_token=') }}',
        filebrowserBrowseUrl: '{{ url('filemanager?type=Files') }}',
        filebrowserUploadUrl: '{{ url('filemanager/upload?type=Files&_token=') }}',
        language: 'en',

    };
    $('.textarea_ltr').ckeditor(textareaLtr);

</script>