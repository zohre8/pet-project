  @foreach ($products as $item)

    @include('front.product.partials.item', ['item'=>$item])

@endforeach
