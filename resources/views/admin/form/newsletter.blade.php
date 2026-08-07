@extends('admin.layouts.app',['tbl'=>true])

@section('content')

  <div class="row mt-5">
    <div class="col-xl-12 col-md-12 col-lg-12">
      <div class="card">
        <div class="card-header  border-0">
          <h4 class="w-100">
            {{$title}}
          </h4>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <button type="button" id="exportExcel" class="btn btn-success mb-3">
                خروجی Excel
            </button>
            <table class="table  table-vcenter text-nowrap table-bordered border-bottom" id="tbl_1">
              <thead>
              <tr>
                <th>
                    <input type="checkbox" id="checkAll">
                </th>
                <th class="border-bottom-0">ردیف

                </th>
                <th class="border-bottom-0">ایمیل</th>
                <th class="border-bottom-0">زمان ثبت</th>
              </tr>
              </thead>
              <tbody>
              @foreach($items as $key=>$item)
                <tr class="{{$item->seen=='no'?'tr_seen':''}}">
                  <td>
                        <input type="checkbox"
                            class="itemCheckbox"
                            name="ids[]"
                            value="{{$item->id}}">
                 </td>
                  <td>{{$key+1}}

                  </td>

                  <td>
                    {{$item->email}}
                  </td>

                  <td>
                    {{ my_jdate($item->created_at,'d F Y') }}
                  </td>
                </tr>

              @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>


@endsection

@push('in_tag_script')
    <script>

   $("#exportExcel").click(function(){

        let ids = [];
        $(".itemCheckbox:checked").each(function(){
            ids.push($(this).val());
        });

        if(ids.length === 0){
            alert('لطفا حداقل یک مورد انتخاب کنید');
            return;
        }

        $.ajax({
            url: "{{ route('admin.newsletter.export') }}",
            type: "POST",
            headers:{
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            data:{
                ids: ids
            },
            success:function(response){

                if(response.status){
                    window.location.href = response.url;
                }
            },
            error:function(){
                alert('خطایی رخ داده است');
            }
        });
    });

    document.addEventListener('DOMContentLoaded', function(){

    let checkAll = document.getElementById('checkAll');

    if(checkAll){

        checkAll.addEventListener('change', function(){

            document.querySelectorAll('.itemCheckbox').forEach(function(item){

                item.checked = checkAll.checked;

            });

        });

    }

});

</script>
@endpush()


