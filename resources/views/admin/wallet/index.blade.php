@extends('admin.layouts.app',['tbl'=>true])
@section('content')

    <div class="row mt-5">

        <div class="col-xl-4">
            <div class="card">
                <div class="card-body text-center">
                    <h6 class="text-muted mb-2">موجودی کیف پول</h6>
                    <h2 class="fw-900 main-color-one-color">{{number_format($wallet->balance)}} تومان</h2>

                    <button type="button"
                            class="btn btn-primary mt-3 w-100"
                            data-toggle="modal"
                            data-target="#chargeModal">
                        <i class="feather feather-plus-circle"></i>
                        شارژ کیف پول
                    </button>
                </div>
            </div>

            @if($chargeRequests->isNotEmpty())
                <div class="card mt-3">
                    <div class="card-header border-0"><h6>درخواست‌های شارژ من</h6></div>
                    <div class="card-body p-0">
                        <table class="table table-sm mb-0">
                            <thead>
                            <tr>
                                <th>مبلغ درخواستی</th>
                                <th>وضعیت</th>
                                <th>تاریخ</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($chargeRequests as $req)
                                <tr>
                                    <td>{{number_format($req->requested_amount)}}</td>
                                    <td>
                                        @if($req->status == 'pending')
                                            <span class="badge bg-warning text-dark">{{$req->statusLabel()}}</span>
                                        @elseif($req->status == 'approved')
                                            <span class="badge bg-success">{{$req->statusLabel()}} ({{number_format($req->approved_amount)}})</span>
                                        @else
                                            <span class="badge bg-danger"
                                                  title="{{$req->admin_note}}">{{$req->statusLabel()}}</span>
                                        @endif
                                    </td>
                                    <td>{{verta($req->created_at)->format('Y/m/d')}}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-xl-8">
            <div class="card">
                <div class="card-header border-0"><h5>تاریخچه تراکنش‌های کیف پول</h5></div>
                <div class="card-body">

                    @if($transactions->isEmpty())
                        <p class="text-muted text-center py-5">هنوز تراکنشی ثبت نشده است.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-vcenter table-bordered" id="tbl_1">
                                <thead>
                                <tr>
                                    <th>نوع تراکنش</th>
                                    <th>مبلغ</th>
                                    <th>توضیحات</th>
                                    <th>سفارش مرتبط</th>
                                    <th>تاریخ</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($transactions as $tx)
                                    <tr>
                                        <td>{{$tx->typeLabel()}}</td>
                                        <td class="{{$tx->amount > 0 ? 'text-success' : 'text-danger'}}">
                                            {{$tx->amount > 0 ? '+' : ''}}{{number_format($tx->amount)}} تومان
                                        </td>
                                        <td>{{$tx->description}}</td>
                                        <td>
                                            @if($tx->order)
                                                <a href="{{panel_route('order.show',$tx->order_id)}}">{{$tx->order->code}}</a>
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td>{{verta($tx->created_at)->format('Y/m/d H:i')}}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif

                </div>
            </div>
        </div>

    </div>

    <div class="modal fade" id="chargeModal" tabindex="-1" role="dialog" aria-labelledby="chargeModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                {{ Form::open([
                    'route' => 'admin.wallet.charge-request.store',
                    'method' => 'POST',
                    'files' => true
                ]) }}
                <div class="modal-header">
                    <h5 class="modal-title" id="chargeModalLabel">
                        شارژ کیف پول
                    </h5>
                    <button type="button"
                            class="close"
                            data-dismiss="modal"
                            aria-label="بستن">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    @if($bank)
                        <div class="alert alert-info font-13">
                            مبلغ مورد نظر را به شماره کارت زیر واریز کرده و
                            تصویر رسید را آپلود کنید.
                            پس از بررسی ادمین، کیف پول شما شارژ خواهد شد.
                            <br>
                            <strong>
                                شماره کارت: <span dir="ltr">{{ implode('-', str_split($bank->cart, 4)) }}</span>
                                <br>
                                به نام {{ $bank->name }}
                            </strong>
                        </div>
                    @endif
                    <div class="form-group">
                        {{ Form::label('requested_amount', 'مبلغ واریزی (تومان) *') }}
                        {{ Form::number('requested_amount', null, [
                            'class' => 'form-control',
                            'min' => 10000,
                            'required' => true,
                            'placeholder' => 'مثلاً 500000'
                        ]) }}
                    </div>
                    <div class="form-group">
                        {{ Form::label('receipt', 'تصویر رسید واریزی *') }}
                        {{ Form::file('receipt', [
                            'class' => 'form-control-file',
                            'accept' => '.jpg,.jpeg,.png,.webp',
                            'required' => true
                        ]) }}
                        <small class="form-text text-muted">
                            فرمت‌های مجاز: JPG، JPEG، PNG و WEBP
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-secondary"
                            data-dismiss="modal">
                        انصراف
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="feather feather-check"></i>
                        ثبت درخواست
                    </button>
                </div>
                {{ Form::close() }}
            </div>
        </div>
    </div>

@endsection
