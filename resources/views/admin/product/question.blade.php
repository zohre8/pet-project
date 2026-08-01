@extends('admin.layouts.app',['req'=>true,'editor'=>true,'file_upload'=>true])

@section('content')
    <div class="row mt-5">
        <div class="col-xl-12 col-md-12 col-lg-12">
            <div class="card">
                <div class="card-header  border-0">
                    <h4 class="card-title">
                        {{$title}}
                    </h4>
                </div>
                <hr>
                <div class="card-body">
                    <table class="table  table-vcenter text-nowrap table-bordered border-bottom" id="tbl_1">
                        <thead>
                        <tr>
                            <th class="border-bottom-0">#</th>
                            <th class="border-bottom-0">نام</th>
                            <th class="border-bottom-0">سوال</th>
                            <th class="border-bottom-0">وضعیت</th>
                            <th class="border-bottom-0">زمان ثبت</th>
                            <th class="border-bottom-0"> جواب سوال</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($items as $key=>$item)
                            <tr class="{{$item->status=='pending'?'tr_seen':''}}">
                            <td>{{$key+1}}</td>
                            <td>
                                {{$item->user->name}}
                            </td>
                            <td>
                                <a tabindex="0" data-toggle="popover" data-trigger="focus" role="button" data-content=" {{ read_lang($item,'message',lang_admin()) }}" data-original-title="شرح پیام" class="popover_125 btn btn-sm btn-primary">کلیک کنید
                                </a>
                            </td>

                            <td>
                                @if($item->status=='active')
                                    <span class="text-success ml-1">فعال</span>
                                    <a href="{{route('admin.product.question.status',[$item->id,'status','pending'])}}">
                                        <i class="fa fa-close text-danger"></i>
                                    </a>
                                @else
                                    <span class="text-danger ml-1">مسدود</span>
                                    <a href="{{route('admin.product.question.status',[$item->id,'status','active'])}}">
                                        <i class="fa fa-check text-success"></i>
                                    </a>
                                @endif
                            </td>

                            <td>
                                {{$item->created_at}}
                            </td>

                            <td>

                                @if($item->replies->count())

                                    <a tabindex="0"
                                    data-toggle="popover"
                                    data-trigger="focus"
                                    role="button"
                                    data-content="{{ read_lang($item->replies->first(),'message',lang_admin()) }}"
                                    data-original-title="پاسخ سوال"
                                    class="popover_125 btn btn-sm btn-info">
                                    مشاهده پاسخ

                                    </a>

                                @else

                                    <a href="javascript:void(0)"
                                    class="btn btn-sm btn-success answer-question"
                                    data-parent="{{ $item->id }}"
                                    data-product="{{ $item->product_id }}">
                                      پاسخ

                                    </a>

                                @endif
                            </td>
                            </tr>

                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="answerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form id="answerForm" method="POST">
                @csrf

                <input type="hidden" name="parent_id" id="parent_id">

                <div class="modal-header">
                    <h5 class="modal-title">ثبت پاسخ</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        &times;
                    </button>
                </div>

                <div class="modal-body">
                    <textarea name="message"
                              class="form-control"
                              rows="6"
                              required></textarea>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-success">
                        ثبت پاسخ
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
@push('in_tag_script')
<script>
     $('.answer-question').click(function () {

    let parentId = $(this).data('parent');
    let productId = $(this).data('product');

    $('#parent_id').val(parentId);

    $('#answerForm').attr(
        'action', '/admin/products/question/store/' + productId
    );

    $('#answerModal').modal('show');
});
  </script>
@endpush
