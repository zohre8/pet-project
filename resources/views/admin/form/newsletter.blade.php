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


