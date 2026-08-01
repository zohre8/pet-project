@php
    $i = $start ?? 0;
@endphp

@foreach($items as $item)

@php
    $i++;
@endphp

<tr
    data-id="{{ $item->id }}"
    data-parent="{{ $parent ?? 0 }}"
    @if(($parent ?? 0) != 0)
        style="display:none"
    @endif
>
    <td>
        {{ $prefix ?? '' }}{{ $i }}
    </td>

    <td >
        {{ $item->title }}
    </td>
    <td colspan="2">
        {{ $item->statusmenu() }}
    </td>
    <td>
        @if($item->photo && is_file($item->photo->path))
            <img src="{{url($item->photo->path)}}" height="100px">
        @else
            ثبت نشده
        @endif
    </td>
    @can('product_category_sort')
        <td>
            {!! Form::open(['method' => 'POST',
            'route' => ['admin.product-category.sort', $item->id] ]) !!}

                <input type="number"
                name="sort"
                class="form-control w-60px"
                value="{{$item->sort}}" onchange="return this.form.submit()">

            {!! Form::close() !!}
        </td>
    @endcan
     <td>
        @if($item->status=='active')
                <span class="text-success ml-1">فعال</span>
                <a href="{{route('admin.product-category.status',
                [$item->id,'status','pending'])}}">
                    <i class="fa fa-close text-danger"></i>
                </a>
            @else
                <span class="text-danger ml-1">مسدود</span>
                <a href="{{route('admin.product-category.status',
                [$item->id,'status','active'])}}">
                    <i class="fa fa-check text-success"></i>
                </a>
            @endif
    </td>
@canany(['product_category_edit','product_category_delete'])
    <td>
        <div class="d-flex">
            @if($item->children->count())
                <button class="action-btns1"
                        type="button"
                        data-toggle="collapse"
                        data-target="#children-{{ $item->id }}"
                        title="نمایش زیر دسته‌ها">

                    <i class="feather feather-plus text-primary"></i>

                </button>
            @endif
            @can('product_category_edit')
                <a href="{{route('admin.product-category.edit',$item->id)}}"
                    class="action-btns1">
                    <i class="feather feather-edit-2  text-success"
                        data-toggle="tooltip" data-placement="top"
                        title="ویرایش"></i>
                </a>
            @endcan
            @can('product_category_delete')
                {!! Form::open(['method' => 'DELETE',
                'route' => ['admin.product-category.destroy', $item->id] ]) !!}

                    <button class="action-btns1" data-toggle="tooltip"
                            data-placement="top" title="حذف"
                            onclick="return confirm('برای حذف مطمئن هستید؟')">
                        <i class="feather feather-trash-2 text-danger"></i>
                    </button>

                {!! Form::close() !!}
            @endcan
        </div>
    </td>
@endcan
</tr>


@if($item->children->count())

<tbody id="children-{{ $item->id }}" class="collapse children-row">

    @include(
        'admin.product.category.each',
        [
            'items'=>$item->children,
            'prefix' => ($prefix ?? '') . $i . '-',
            'start'=>0
        ]
    )

</tbody>

@endif


@endforeach
