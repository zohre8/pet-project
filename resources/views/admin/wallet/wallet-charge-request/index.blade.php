@extends('admin.layouts.app',['tbl'=>true])
@section('content')

    <div class="row mt-5">
        <div class="col-xl-12">
            <div class="card">
                <div class="card-header border-0 d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">{{$title}}</h4>
                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#editBankModal">
                        <i class="feather feather-edit"></i> ویرایش حساب بانکی
                    </button>
                </div>
                <div class="card-body border-bottom">
                    <form method="GET" class="d-flex">
                        <select name="status" class="form-control select2-show-search" style="max-width:220px"
                                onchange="this.form.submit()">
                            <option value="">همه وضعیت‌ها</option>
                            <option value="pending" {{request('status')=='pending'?'selected':''}}>در انتظار بررسی
                            </option>
                            <option value="approved" {{request('status')=='approved'?'selected':''}}>تایید شده</option>
                            <option value="rejected" {{request('status')=='rejected'?'selected':''}}>رد شده</option>
                        </select>
                    </form>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-vcenter table-bordered" id="tbl_1">
                            <thead>
                            <tr>
                                <th>کاربر</th>
                                <th>مبلغ درخواستی</th>
                                <th>رسید</th>
                                <th>وضعیت</th>
                                <th>تاریخ</th>
                                <th>عملیات</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($items as $item)
                                <tr>
                                    <td>{{$item->user->name}}</td>
                                    <td>{{number_format($item->requested_amount)}} تومان</td>
                                    <td>
                                        @if($item->receipt && is_file($item->receipt->path))
                                            <a href="{{url($item->receipt->path)}}" target="_blank"
                                               class="btn btn-sm btn-outline-secondary">
                                                <i class="feather feather-image"></i> مشاهده رسید
                                            </a>
                                        @else
                                            <span class="text-muted">رسیدی ثبت نشده</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->status == 'pending')
                                            <span class="badge badge-warning">در انتظار بررسی</span>
                                        @elseif($item->status == 'approved')
                                            <span class="badge badge-success">تایید شده ({{number_format($item->approved_amount)}})</span>
                                        @else
                                            <span class="badge badge-danger">رد شده</span>
                                        @endif
                                    </td>
                                    <td>{{verta($item->created_at)->format('Y/m/d H:i')}}</td>
                                    <td>
                                        @if($item->status == 'pending')
                                            <button type="button" class="btn btn-sm btn-success" data-toggle="modal"
                                                    data-target="#approveModal{{$item->id}}">تایید
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" data-toggle="modal"
                                                    data-target="#rejectModal{{$item->id}}">رد
                                            </button>
                                        @else
                                            <span class="text-muted font-12">
                                            {{$item->admin_note}}
                                            <br>
                                            توسط {{$item->reviewer->name ?? '-'}} در {{verta($item->reviewed_at)->format('Y/m/d')}}
                                        </span>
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
    </div>

    <div class="modal fade" id="editBankModal" tabindex="-1" role="dialog" aria-labelledby="editBankModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                {{ Form::open(['route' => ['admin.bank.update', $bank->id], 'method' => 'PATCH']) }}
                <div class="modal-header">
                    <h5 class="modal-title" id="editBankModalLabel">ویرایش اطلاعات حساب بانکی</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="بستن">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        {{ Form::label('name', 'نام صاحب حساب *') }}
                        {{ Form::text('name', $bank->name ?? null, ['class' => 'form-control', 'required' => true, 'placeholder' => 'نام صاحب حساب را وارد کنید']) }}
                    </div>
                    <div class="form-group mb-0">
                        {{ Form::label('cart', 'شماره کارت *') }}
                        {{ Form::text('cart', $bank->cart ?? null, ['class' => 'form-control', 'required' => true, 'placeholder' => 'شماره کارت ۱۶ رقمی', 'dir' => 'ltr']) }}
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">انصراف</button>
                    <button type="submit" class="btn btn-primary">ذخیره تغییرات</button>
                </div>
                {{ Form::close() }}
            </div>
        </div>
    </div>

    @foreach($items as $item)
        @if($item->status == 'pending')
            <div class="modal fade" id="approveModal{{$item->id}}" tabindex="-1" role="dialog"
                 aria-labelledby="approveModalLabel{{$item->id}}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        {{ Form::open(['route' => ['admin.wallet-charge-request.approve', $item->id], 'method' => 'POST']) }}
                        <div class="modal-header"><h5 class="modal-title" id="approveModalLabel{{$item->id}}">تایید
                                درخواست شارژ</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="بستن"><span
                                    aria-hidden="true">×</span></button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                {{Form::label('approved_amount_'.$item->id, 'مبلغ نهایی تایید (تومان) *')}}
                                {{Form::number('approved_amount', $item->requested_amount, ['class' => 'form-control', 'id' => 'approved_amount_'.$item->id, 'required' => true])}}
                                <small class="text-muted">در صورت نیاز می‌توانید مبلغ را ویرایش کنید</small></div>
                            <div class="form-group mb-0">
                                {{Form::label('admin_note_'.$item->id, 'یادداشت (اختیاری)')}}
                                {{Form::textarea('admin_note', null, ['class' => 'form-control', 'id' => 'admin_note_'.$item->id, 'rows' => 2])}} </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">انصراف</button>
                            <button type="submit" class="btn btn-success"
                                    onclick="return confirm('کیف پول کاربر شارژ شود؟')">تایید و شارژ
                            </button>
                        </div>
                        {{ Form::close() }} </div>
                </div>
            </div>

            <div class="modal fade" id="rejectModal{{$item->id}}" tabindex="-1" role="dialog"
                 aria-labelledby="rejectModalLabel{{$item->id}}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        {{ Form::open(['route' => ['admin.wallet-charge-request.reject', $item->id], 'method' => 'POST']) }}
                        <div class="modal-header">
                            <h5 class="modal-title" id="rejectModalLabel{{$item->id}}">رد درخواست شارژ</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="بستن">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group mb-0">
                                {{Form::label('reject_note_'.$item->id, 'دلیل رد (الزامی) *')}}
                                {{Form::textarea('admin_note', null, ['class' => 'form-control', 'id' => 'reject_note_'.$item->id, 'rows' => 3, 'required' => true, 'placeholder' => 'دلیل رد درخواست را وارد کنید...'])}}
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">انصراف</button>
                            <button type="submit" class="btn btn-danger">رد درخواست</button>
                        </div>
                        {{ Form::close() }}
                    </div>
                </div>
            </div>
        @endif
    @endforeach
@endsection
