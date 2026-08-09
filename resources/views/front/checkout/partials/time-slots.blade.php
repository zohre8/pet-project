@if($slots->isEmpty())

    <div class="d-flex pt-4 align-items-center border-top">
        <i class="bi bi-clock fs-4 text-secondary"></i>
        <span class="fs-6 mt-1 fw-bold ms-2">این روش ارسال زمان‌بندی خاصی ندارد</span>
    </div>

@else

    <div class="d-flex pt-4 align-items-center border-top">
        <i class="bi bi-clock fs-4 text-secondary"></i>
        <span class="fs-6 mt-1 fw-bold ms-2">انتخاب زمان ارسال</span>
    </div>

    <ul class="nav nav-tabs mt-xl-3 mt-5 pt-xl-0 pt-5" role="tablist">
        @foreach($slots as $date => $daySlots)
            <li class="nav-item" role="presentation">
                <button class="nav-link {{$loop->first ? 'active' : ''}} bg-transparent cart-tab" data-bs-toggle="tab" data-bs-target="#slot-day-{{$date}}" type="button" role="tab">
                    <strong class="fs-5 fw-bold">{{verta($date)->format('l')}}</strong>
                    <span class="d-block fs-6 mt-2">{{verta($date)->format('d F')}}</span>
                </button>
            </li>
        @endforeach
    </ul>

    <div class="tab-content border-bottom pb-4">
        @foreach($slots as $date => $daySlots)
            <div class="tab-pane fade {{$loop->first ? 'show active' : ''}}" id="slot-day-{{$date}}" role="tabpanel">
                <div class="py-4">
                    <div class="time-option">
                        @foreach($daySlots as $slot)
                            <input type="radio" id="slot-{{$slot->id}}" name="shipping_time_slot_id" value="{{$slot->id}}"
                                {{$slot->isFull() ? 'disabled' : ''}}>
                            <label for="slot-{{$slot->id}}">
                                {{substr($slot->start_time,0,5)}} تا {{substr($slot->end_time,0,5)}}
                                @if($slot->extra_cost > 0)
                                    (+{{number_format($slot->extra_cost)}} تومان)
                                @endif
                                @if($slot->isFull())
                                    (تکمیل)
                                @endif
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>

@endif
