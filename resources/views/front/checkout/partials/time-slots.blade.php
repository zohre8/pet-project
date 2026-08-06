@if($slots->isEmpty())
    <p class="text-muted font-13">بازه زمانی خاصی برای این روش ارسال تعریف نشده است.</p>
@else
    <label class="font-14 fw-bold mb-2 d-block">انتخاب زمان ارسال</label>

    <ul class="nav nav-pills mb-3" role="tablist">
        @foreach($slots as $date => $daySlots)
            <li class="nav-item">
                <button class="nav-link {{$loop->first ? 'active' : ''}}" data-bs-toggle="pill" data-bs-target="#slot-{{$date}}" type="button">
                    {{ verta($date)->format('d F') }}
                </button>
            </li>
        @endforeach
    </ul>

    <div class="tab-content">
        @foreach($slots as $date => $daySlots)
            <div class="tab-pane fade {{$loop->first ? 'show active' : ''}}" id="slot-{{$date}}">
                <div class="d-flex flex-wrap gap-2">
                    @foreach($daySlots as $slot)
                        <label class="border rounded-2 p-2 pointer {{$slot->isFull() ? 'opacity-50' : ''}}">
                            <input type="radio" name="shipping_time_slot_id" value="{{$slot->id}}"
                                   class="me-1" {{$slot->isFull() ? 'disabled' : ''}}>
                            {{substr($slot->start_time,0,5)}} تا {{substr($slot->end_time,0,5)}}
                            @if($slot->extra_cost > 0)
                                <small class="text-danger">(+{{number_format($slot->extra_cost)}})</small>
                            @endif
                            @if($slot->isFull())
                                <small class="text-muted">(تکمیل)</small>
                            @endif
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
@endif
