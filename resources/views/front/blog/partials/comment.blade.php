<div class="comment-item">
    <div class="comment-item-avatar d-sm-flex d-none">
        <div class="comment-item-avatar-img">
        <a href="" class="rounded-circle">
            <img src="{{$comment->user->photo && is_file($comment->user->photo->path)?url($comment->user->photo->path): URL::asset('assets/admin/images/admin.jpg')}}" class="rounded-circle" width="40" alt="" />
        </a>
        </div>
    </div>
    <div class="comment-item-desc">
        <div class="comment-item-avatar d-sm-none d-flex mb-2">
        <div class="comment-item-avatar-img">
            <a href="" class="rounded-circle">
            <img src="{{$comment->user->photo && is_file($comment->user->photo->path)?url($comment->user->photo->path): URL::asset('assets/admin/images/admin.jpg')}}" class="rounded-circle" width="40" alt="" />
            </a>
        </div>
        </div>
        <div class="comment-item-title">
        <div class="comment-date">
            <p class="text-muted comment-date-auther"> {{ $comment->user->name }}</p>
            <p class="text-muted comment-date-speractor">–</p>
            <p class="text-muted comment-date-date">{{ my_jdate($comment->created_at,'d F Y') }}</p>

        </div>
        </div>
        <div class="comment-item-content">
        <p>{{ $comment->comment }}</p>
        @if($comment->replies->count())
            @foreach($comment->replies as $reply)
                    @include('front.blog.partials.reply',[ 'reply'=>$reply])
            @endforeach
        @endif

        </div>
        @auth
            <a href="javascript:void(0)"
                class="btn main-color-one-bg px-4 btn-sm reply-btn"
                data-id="{{ $comment->id }}">
                پاسخ
            </a>

            @include('front.blog.partials.reply_form',[

                'id'=>$comment->id,
            ])
        @endauth
    </div>
</div>
