<div id="reply-form-{{ $id }}" class="reply-form mt-3" style="display:none">

    <form action="{{ route('front.send.comment', $item->id) }}" method="POST">
        @csrf

        <input type="hidden" name="parent_id" value="{{ $id }}">

        <textarea name="comment" class="form-control mb-2" rows="4"></textarea>

        <input type="hidden" name="user_id" value="{{ auth()->id() }}">
        <input type="hidden" name="email" value="{{ auth()->user()->email ?? '' }}">

        <button class="btn main-color-one-bg btn-sm">
            ارسال پاسخ
        </button>

    </form>

</div>
