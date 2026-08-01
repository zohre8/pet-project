<?php

namespace App\Http\Controllers\Admin\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\AttributRequest;
use App\Models\Attribute;
use App\Models\Photo;
use App\Services\PhotoService;
use Illuminate\Http\Request;

class AttributController extends Controller
{
       public function controller_title($type)
    {
        switch ($type) {
            case 'index':
                return 'ویژگی ها';
                break;
            case 'create':
                return 'افزودن ویژگی';
                break;
            case 'edit':
                return 'ویرایش ویژگی';
                break;
            case 'url_back':
                return route('admin.attribut.index');
                break;
            default:
                return '';
                break;
        }
    }

    public function __construct()
    {
        $this->middleware('permission:product_feature_list', ['only' => ['index', 'show']]);
        $this->middleware('permission:product_feature_create', ['only' => ['create', 'store']]);
        $this->middleware('permission:product_feature_edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:product_feature_delete', ['only' => ['destroy']]);
        $this->middleware('permission:product_feature_sort', ['only' => ['sort']]);
        $this->middleware('permission:product_feature_status', ['only' => ['status']]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //orderByDesc
        $items=Attribute::orderBy('sort')->get();
        return view('admin.product.attribut.index',compact('items'), ['title' => $this->controller_title('index')]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $url_back = $this->controller_title('url_back');
        return view('admin.product.attribut.create', compact('url_back'), ['title' => $this->controller_title('index')]);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AttributRequest $request)
    {
       try{

         $item=Attribute::create([
            'title'=>$request->title,
            // 'use_in_variant'=>$request->use_in_variant,
            'show_in_filter'=>$request->show_in_home,
            'status'=>$request->status
         ]);

           //create product

           if ($request->hasFile('photo')) {
                PhotoService::upload(
                    $item,
                    $request->photo,
                    'assets/admin/uploads/attribute',
                    'photo'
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
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $url_back = $this->controller_title('url_back');
        $item = Attribute::findOrFail($id);
        return view('admin.product.attribut.edit', compact('item','url_back'), ['title' => $this->controller_title('index')]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AttributRequest $request, $id)
    {
       $item=Attribute::findOrFail($id);

       try{
           Attribute::where('id',$id)->update([
            'title'=>$request->title,
            // 'use_in_variant'=>$request->use_in_variant,
            'show_in_filter'=>$request->show_in_home,
            'status'=>$request->status
           ]);

            //edit product
            if ($request->hasFile('photo')) {
                PhotoService::replace(
                    $item,
                    $request->photo,
                    'assets/admin/uploads/attribute',
                    'photo'
                );
            }

            store_lang($item, $request, ['title', 'status'], 'edit');

            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت ویرایش شد');

       }catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای ویرایش به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = Attribute::findOrFail($id);
        try {

            $item->delete();
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت حذف شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', $e->getMessage());
        }
    }

    public function status($id,$type,$status)
    {
         $item = Attribute::where('id',$id)->firstOrFail();
          try {
            if (!$item->canChangeStatus()) {
                return back()->with('err_message', 'این ویژگی به محصول یا زیر آیتم متصل است و امکان تغییر وضعیت ندارد.');
            }
            $item->$type=$status;
            $item->update();
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت تغییر وضعیت شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای حذف به مشکل خوردیم، مجدد تلاش کنید');
        }

    }

    public function sort($id, Request $request)
    {
         $item = Attribute::where('id',$id)->firstOrFail();
          try {
            $item->sort=$request->sort;
            $item->update();
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت سورت شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای حذف به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function status_variant($id,$type,$status)
    {

        $item = Attribute::where('id',$id)->firstOrFail();
        //dd($item->items()->count());
          try {


            if($item->status == 'active')
            {
                if ($item->isUsedInProducts()) {
                    return back()
                    ->with('err_message', 'این ویژگی به محصول متصل است و امکان تغییر تنوع محصول ندارد.');
                }
            $item->$type=$status;
            $item->update();
            return redirect($this->controller_title('url_back'))
            ->with('flash_message', 'این ویژگی به عنوان تنوع محصول انتخاب شد');
            }else{
                return redirect()->back()->withInput()
                ->with('err_message', 'این ویژگی فعال نیست ابتدا این ویژگی را فعال کنید');

            }
        } catch (\Exception $e) {
            return redirect()->back()->withInput()
            ->with('err_message', 'برای انتخاب به عنوان تنوع محصول به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function status_filter($id,$type,$status)
    {
        $item=Attribute::where('id',$id)->firstOrFail();
        try{
            if($item->status == 'active')
            {
                if ($item->isFilterInProducts()) {
                    return back()
                    ->with('err_message', 'این ویژگی به محصول و امکان تغییر نمایش فیلتر ندارد.');
                }

                $item->$type=$status;
                $item->update();
                return redirect($this->controller_title('url_back'))
                ->with('flash_message', 'وضعیت نمایش در فیلتر با موفقیت تغییر کرد.');
            }else{
                return redirect()->back()->withInput()
                ->with('err_message', 'این ویژگی فعال نیست ابتدا این ویژگی را فعال کنید');

            }

        }catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message','در تغییر وضعیت نمایش در فیلتر مشکلی به وجود آمد.');
        }
    }

      // if($status=='yes')
            // {
            //    $count = Attribute::where('show_in_home', 'yes')
            //     ->where('id', '!=', $id)
            //     ->count();
            //     if ($count >= 2) {
            //     return redirect()->back()->with(
            //         'err_message',
            //         'حداکثر دو ویژگی می‌توانند در صفحه اصلی نمایش داده شوند.'
            //     );
            // }

            // }
}
