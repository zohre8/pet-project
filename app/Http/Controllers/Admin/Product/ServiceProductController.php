<?php

namespace App\Http\Controllers\Admin\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\product\ServiceItemRequest;
use App\Http\Requests\Product\ServiceProductRequest;
use App\Http\Requests\Product\ServicItemRequest;
use App\Models\Photo;
use App\Models\Product;
use App\Models\ServiceItem;
use App\Models\ServiceProduct;
use App\Models\ServiceProductItem;
use App\Services\PhotoService;
use Illuminate\Http\Request;

class ServiceProductController extends Controller
{
        public function controller_title($type)
    {
        switch ($type) {
            case 'index':
                return 'سرویس‌ها ';
                break;
            case 'create':
                return 'افزودن سرویس‌';
                break;
            case 'edit':
                return 'ویرایش سرویس‌';
                break;
            case 'url_back':
                return route('admin.product-service.index');
                break;
            case 'url_back_pro':
                return route('admin.product.index');
                break;
            default:
                return '';
                break;
        }
    }

    public function __construct()
    {
        $this->middleware('permission:service_product_list', ['only' => ['index', 'show']]);
        $this->middleware('permission:service_product_create', ['only' => ['create', 'store']]);
        $this->middleware('permission:service_product_edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:service_product_delete', ['only' => ['destroy']]);
    }
   public function index()
    {
        $items = ServiceProduct::orderByDesc('id')
            ->withCount([
                'serviceItems'
            ])
            ->get();

        return view(
            'admin.product.service.index',
            compact('items'),
            ['title' => $this->controller_title('index')]
        );
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $url_back = $this->controller_title('url_back');

         return view('admin.product.service.create', compact('url_back'), ['title' => $this->controller_title('create')]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ServiceProductRequest $request)
    {
        try{

             $item=ServiceProduct::create([
                'title'=>$request->title,
                'type'=>$request->type,
                'status'=>$request->status
            ]);


               if ($request->hasFile('icon')) {
                    PhotoService::upload(
                        $item,
                        $request->icon,
                        'assets/admin/uploads/product/service',
                        'icon'
                    );
                }

            store_lang($item, $request, ['title','status'], 'create');

            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت افزوده شد');

        }catch (\Exception $e) {

            return redirect()->back()->withInput()->with('err_message', 'برای افزودن به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show( $id)
    {
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( $id)
    {
        $url_back = $this->controller_title('url_back');
        $item = ServiceProduct::findOrFail($id);

        return view('admin.product.service.edit', compact('item','url_back'), ['title' => $this->controller_title('edit')]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ServiceProductRequest $request,  $id)
    {
         $item=ServiceProduct::findOrFail($id);

          try{

                 ServiceProduct::where('id',$id)->update([
                    'title'=>$request->title,
                    'type'=>$request->type,
                    'status'=>$request->status
                ]);

                if ($request->hasFile('icon')) {
                        PhotoService::replace(
                            $item,
                            $request->icon,
                            'assets/admin/uploads/product/service',
                            'icon'
                        );
                    }

                store_lang($item, $request, ['title', 'status'], 'edit');
                return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت ویرایش شد');

            }catch (\Exception $e) {

            return redirect()->back()->withInput()->with('err_message', 'برای افزودن به مشکل خوردیم، مجدد تلاش کنید');
        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( $id)
    {
        $item=ServiceProduct::findOrFail($id);

       try {
            $item->delete();
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت حذف شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای حذف به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function status($id,$type,$status)
    {
        $item = ServiceProduct::where('id',$id)->firstOrFail();

          try {
            $item->$type=$status;
            $item->update();
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت تغییر وضعیت شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای تغییر وضعیت به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    //service_item
    public function service_item($id)
    {
        $url_back = $this->controller_title('url_back');
        $Service = ServiceProduct::findOrFail($id);

        $service_items=ServiceItem::where('service_product_id',$id)->orderByDesc('id')->get();

        return view('admin.product.service.item',compact(
            'Service',
            'url_back',
            'service_items'
        ), [
            'title' => $this->controller_title('services') . ' ' . $Service->title
        ]);
    }


    public function service_item_new(ServiceItemRequest $request,$id)
    {
         try{
           $item= ServiceItem::create([
                'service_product_id' => $id,
                'value'            => $request->value,
                'status'            => $request->status,
            ]);

             return redirect()->back()->with('flash_message',' ایتم سرویس با موفقیت ثبت شد.' );
        }catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message','برای افزودن به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

     public function service_item_update(ServiceItemRequest $request,$id)
    {
        try{
            $item = ServiceItem::findOrFail($id);
            $item->update([
                'value' => $request->value,
                'status'=> $request->status,
            ]);
            return redirect()->back()->with('flash_message','ایتم سرویس با موفقیت ویرایش شد.' );
        }catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message','برای افزودن به مشکل خوردیم، مجدد تلاش کنید');
        }
    }


    public function service_item_remove($id)
    {
       $item = ServiceItem::findOrFail($id);

        try{

            $item->delete();
            return redirect()->back()->with('flash_message','ایتم سرویس با موفقیت حذف شد.' );

        }catch (\Exception $e) {

            return redirect()->back()->withInput()->with('err_message', 'برای افزودن به مشکل خوردیم، مجدد تلاش کنید');
        }
    }


    //service
    public function product_service($id)
    {
        $url_back = $this->controller_title('url_back_pro');
        $product = Product::findOrFail($id);

        $services=ServiceProduct::active()->get();
        $service_items=ServiceProductItem::where('prouduct_id',$id)->orderByDesc('id')->get();

        return view('admin.product.service',compact(
            'product',
            'services',
            'url_back',
            'service_items'
        ), [
            'title' => $this->controller_title('services') . ' ' . $product->title
        ]);
    }

    public function product_service_new(ServicItemRequest $request, $id)
    {
       try{
           $item= ServiceProductItem::create([
                'prouduct_id'      => $id,
                'service_product_id' => $request->service_product_id,
                'service_product_items'=>$request->service_product_items,
                'value'            => $request->value,
                'status'=>$request->status
            ]);
            return redirect()->back()->with('flash_message','سرویس های محصول با موفقیت ثبت شد.' );
        }catch (\Exception $e) {
            dd($e->getMessage());
            return redirect()->back()->withInput()->with('err_message','برای افزودن به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function product_service_update(ServicItemRequest $request, $id)
    {
        try{

            $item = ServiceProductItem::findOrFail($id);

            $item->update([
                'service_product_item_id' => $request->service_product_item_id,
                'value' => $request->value,
                'status'=>$request->status
            ]);

            return redirect()->back()->with('flash_message','سرویس های محصول با موفقیت ویرایش شد.' );
        }catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message','برای افزودن به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function product_service_remove($id)
    {
        $item = ServiceProductItem::findOrFail($id);

        try{

            $item->delete();
            return redirect()->back()->with('flash_message','سرویس های محصول با موفقیت حذف شد.' );

        }catch (\Exception $e) {

            return redirect()->back()->withInput()->with('err_message', 'برای افزودن به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function months($serviceId)
    {
        $items = ServiceItem::where('service_product_id', $serviceId)
            ->where('status', 'active')
            ->select('id', 'value')
            ->get();

        return response()->json($items);
    }
}
