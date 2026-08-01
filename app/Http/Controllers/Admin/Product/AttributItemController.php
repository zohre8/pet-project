<?php

namespace App\Http\Controllers\Admin\Product;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\AttributeItem;
use Illuminate\Http\Request;

class AttributItemController extends Controller
{
      public function controller_title($type)
    {
        switch ($type) {
            case 'index':
                return 'ایتم ویژگی ';
                break;
            case 'create':
                return 'افزودن ایتم جدید ویژگی';
                break;
            case 'edit':
                return 'ویرایش  ایتم ویژگی';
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
    public function index($id)
    {
        $item=Attribute::findOrFail($id);
        $url_back = $this->controller_title('url_back');
        $attribut_items=AttributeItem::where('attribute_id',$id)->orderByDesc('id')->get();
        return view('admin.product.attribut.item.index', compact('item','url_back','attribut_items'), ['title' => $this->controller_title('index')]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try{

         $item=AttributeItem::create([
            'attribute_id'=>$request->attribute_item_id,
            'title'=>$request->title,
            'status'=>$request->status
         ]);

         store_lang($item, $request, ['title','status'], 'create');

         return redirect()->back()->with('flash_message', 'اطلاعات با موفقیت افزوده شد');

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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $item=AttributeItem::findOrFail($id);

       try{

            if ( $item->status != $request->status && $item->isUsedInProducts())
                {
                    return  redirect()->back()
                    ->with('err_message', 'امکان تغییر وضعیت این مقدار وجود ندارد زیرا در محصولات استفاده شده است.');
                }

            AttributeItem::where('id',$id)->update([
                'title'=>$request->title,
                'status'=>$request->status
            ]);

            store_lang($item, $request, ['title', 'status'], 'edit');

            return redirect()->back()->with('flash_message', 'اطلاعات با موفقیت ویرایش شد');

       }catch (\Exception $e) {
        dd($e->getMessage());
            return redirect()->back()->withInput()->with('err_message', 'برای ویرایش به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        $item = AttributeItem::findOrFail($id);

//         dd(
//     $item->isUsedInProducts(),
//     $id
// );
        try {
            if ($item->isUsedInProducts()) {
                return redirect()->back()
                ->with('err_message', 'امکان حذف این مقدار وجود ندارد زیرا در محصولات استفاده شده است.');
            }
            $item->delete();
             return redirect()->back()->with('flash_message', 'اطلاعات با موفقیت حذف شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای حذف به مشکل خوردیم، مجدد تلاش کنید');
        }
    }


}
