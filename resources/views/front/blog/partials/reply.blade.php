<div class="comment-item mt-2">
    <div class="comment-item-avatar d-sm-flex d-none">
    <div class="comment-item-avatar-img">
        <a href="" class="rounded-circle">
        <img src="{{$reply->user->photo && is_file($reply->user->photo->path)?url($reply->user->photo->path): URL::asset('assets/admin/images/admin.jpg')}}" class="rounded-circle" width="40" alt="" />
        </a>
    </div>
    </div>
    <div class="comment-item-desc com-response">
    <div class="comment-item-avatar d-sm-none d-flex mb-2">
        <div class="comment-item-avatar-img">
        <a href="" class="rounded-circle">
            <img src="{{$reply->user->photo && is_file($reply->user->photo->path)?url($reply->user->photo->path): URL::asset('assets/admin/images/admin.jpg')}}" class="rounded-circle" width="40" alt="" />
        </a>
        </div>
    </div>
    <div class="comment-item-title">
        <div class="comment-date">
        <p class="text-muted comment-date-auther">{{ $reply->user->name }}</p>
        <p class="text-muted comment-date-speractor">–</p>
        <p class="text-muted comment-date-date">{{ my_jdate($reply->created_at,'d F Y') }}</p>
        </div>
    </div>
    <div class="comment-item-content">
        <p>{{ $reply->comment }}</p>
    </div>
    @auth
        <a href="javascript:void(0)"
            class="btn main-color-one-bg px-4 btn-sm reply-btn"
            data-id="{{ $reply->id }}">
            پاسخ
        </a>

        @include('front.blog.partials.reply_form',[
            'id'=>$reply->id,
        ])
    @endauth
    </div>
</div>
