<?php

namespace App\Http\Controllers\Admin\Product;

use App\Http\Controllers\Controller;
use App\Models\Discount;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DiscountController extends Controller
{
        public function controller_title($type)
    {
        switch ($type) {
            case 'index':
                return 'لیست تخفیف ها';
                break;
            case 'create':
                return 'افزودن تخفیف';
                break;
            case 'edit':
                return 'ویرایش تخفیف';
                break;
            case 'url_back':
                return route('admin.discount.index');
                break;
            default:
                return '';
                break;
        }
    }

       public function __construct()
    {
        $this->middleware('permission:coupon_list', ['only' => ['index', 'show']]);
        $this->middleware('permission:coupon_create', ['only' => ['create', 'store']]);
        $this->middleware('permission:coupon_edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:coupon_delete', ['only' => ['destroy']]);
        $this->middleware('permission:coupon_sort', ['only' => ['sort']]);
        $this->middleware('permission:coupon_status', ['only' => ['status']]);
    }
    public function index()
    {
        $items=Discount::orderByDesc('id')->get();
        return view('admin.product.discount.index', compact( 'items'), ['title' => $this->controller_title('index')]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       $url_back = $this->controller_title('url_back');
        return view('admin.product.discount.create', compact('url_back'), ['title' => $this->controller_title('index')]);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

         try{
            $code = Str::upper(Str::random(10));


          Discount::create([
                'code'        => $code,
                'title'       => $request->title,
                'amount'      => $request->amount,
                'limit_user'  => $request->limit_user,
                'expires_at'  =>  to_gregorian_datetime($request->expires_at),

            ]);

            return redirect($this->controller_title('url_back'))->with('flash_message','تخفیف با موفقیت ثبت شد.' );

        }catch (\Exception $e) {
            dd($e->getMessage());

            return redirect()->back()->withInput()->with('err_message','برای افزودن به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $url_back = $this->controller_title('url_back');
        $item = Discount::findOrFail($id);
        return view('admin.product.discount.edit', compact('url_back','item'), ['title' => $this->controller_title('index')]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
          try{
            Discount::where('id', $id)->update([
                'title'       => $request->title,
                'amount'      => $request->amount,
                'limit_user'  => $request->limit_user,
                'expires_at'  => to_gregorian_datetime($request->expires_at),
            ]);

            return redirect($this->controller_title('url_back'))->with('flash_message','تخفیف با موفقیت ویرایش شد.' );
        }catch (\Exception $e) {

            return redirect()->back()->withInput()->with('err_message', 'برای افزودن به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
          $item = Discount::findOrFail($id);
        try{
           $item->delete();
            return redirect($this->controller_title('url_back'))->with('flash_message','تخفیف با موفقیت حذف شد.' );

        }catch (\Exception $e) {

            return redirect()->back()->withInput()->with('err_message', 'برای افزودن به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

     public function status($id,$type,$status)
    {
        $item = Discount::where('id',$id)->firstOrFail();
          try {
            $item->$type=$status;
            $item->update();
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت تغییر وضعیت شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای تغییر وضعیت به مشکل خوردیم، مجدد تلاش کنید');
        }
    }
}
