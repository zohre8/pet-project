<div style="margin-right: {{ $level * 40 }}px">

    <div class="card mb-2">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-2">

                <strong>
                    {{$comment->user->name ?? 'کاربر'}}
                </strong>

                <small class="text-muted">
                    {{ my_jdate($comment->created_at,'d F Y') }}
                </small>

            </div>


            <p>
                {{$comment->comment}}
            </p>


        </div>

    </div>


    @foreach($comment->replies as $reply)

        @include('admin.blog.comment_item',[
            'comment'=>$reply,
            'level'=>$level+1
        ])

    @endforeach

</div>
