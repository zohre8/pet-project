  @foreach ($comments as $comment )
        <div class="box_users_comment mt-3 p-4 border rounded-3">
            <div class="row">
                <div class="col-lg-3 border-end">
                <div class="box_message_light text-success font-13 fw-bold">
                    <i class="bi bi-cart-check"></i>
                    خریدار از {{ $titel ?? $title  }}
                </div>
                <div class="box_message_dislike text-success mt-3 font-14">
                    <i class="bi {{ $comment->recommendIcon() }}"></i>
                        {{ $comment->recommendText() }}
                </div>
                </div>
                <div class="col-lg-9 ps-lg-4">
                    <div class="box_comment_header mt-4 mt-lg-0">

                        <span class="fw-bold fs-5">
                            {{ $comment->title }}
                        </span>
                        <br>

                        <span class="text-muted font-12 mt-1 d-inline-block">
                            توسط {{ $comment->name }}
                            در تاریخ {{ verta($comment->created_at)->format('d F Y') }}
                        </span>

                    </div>
                    <div class="row mt-4">
                        <div class="col-md-12">
                            <p class="box_text_comment lh-lg">
                                {{ $comment->comment }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
