<?php

namespace App\Http\Controllers\Admin\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\ProductRequest;
use App\Http\Requests\Product\ServicItemRequest;
use App\Models\AttributeItem;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Photo;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductCategory;
use App\Models\ProductComment;
use App\Models\ProductQuestion;
use App\Models\ProductVariant;
use App\Models\ServiceProduct;
use App\Models\ServiceProductItem;
use App\Models\Tag;
use App\Models\Attribute;
use App\Services\PhotoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use productbon\productbon;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function controller_title($type)
    {
        switch ($type) {
            case 'index':
                return 'محصولات';
                break;
            case 'create':
                return 'افزودن محصول';
                break;
            case 'edit':
                return 'ویرایش محصول';
                break;
            case 'comment':
                return 'نظرات کاربران';
                break;
            case 'url_back':
                return route('admin.product.index');
                break;
            default:
                return '';
                break;
        }
    }

    public function __construct()
    {
        $this->middleware('permission:product_list', ['only' => ['index', 'show']]);
        $this->middleware('permission:product_create', ['only' => ['create', 'store']]);
        $this->middleware('permission:product_edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:product_delete', ['only' => ['destroy']]);
        $this->middleware('permission:product_sort', ['only' => ['sort']]);
    }

    public function index()
    {
        $items = Product::with('categories.parent.parent','brand','photo')
        ->withCount([
            'attributes',
            'comments',
            'services',
            'questions'
        ])
        ->orderByDesc('id')->get();
        return view('admin.product.index', compact('items'), ['title' => $this->controller_title('index')]);
    }

    public function show($id)
    {

    }

    public function create()
    {
        $url_back = $this->controller_title('url_back');
        $cats = Category::whereNull('parent_id')->orderBy('sort')->get();
        $brands=Brand::orderBy('sort') ->get();
        $variant = Attribute::where('use_in_variant','yes')->get();
        $tags=Tag::orderBy('sort') ->get();
        return view(
            'admin.product.create',
            compact('url_back', 'cats','brands','tags','variant'),
            ['title' => $this->controller_title('create')]
        );
    }

    public function store(ProductRequest $request)
    {
        try {
                $item = Product::create([
                  //  'category_id' => $request->category_id,
                    'brand_id' => $request->brand,
                    'title' => $request->title,
                    'title_en' => $request->title_en,
                    'code' => 'PET.' . now()->format('ymd') . rand(1000,9999),
                    'description' => $request->text,
                    'review'=>$request->review,
                    'seo_title'=>$request->title_page,
                    'seo_description'=>$request->description,
                    'seo_keywords' => $request->key_word,
                    'slug' =>$request->slug,
                    'status' => $request->status,
                    'fast_shipping'=> $request->fast_shipping,
                    // 'discount'=>$request->discount,
                    'stock'=>$request->stock,
                    'min_stock'=>$request->min_stock,
                    'tags' => $request->tags ?? [],
                ]);

                $categoryIds = json_decode($request->category_ids, true) ?? [];

                $item->categories()->sync($categoryIds);

            //create product
            if ($request->hasFile('photo')) {
                    PhotoService::upload(
                        $item,
                        $request->photo,
                        'assets/admin/uploads/product-category',
                        'photo'
                    );
                }
            //added gallery photos
            if ($request->hasFile('photos')) {

                PhotoService::uploadGallery(
                    $item,
                    $request->file('photos'),
                    'assets/admin/uploads/product-photos/'
                );

            }


            if ($request->filled('variants')) {

                foreach ($request->variants as $variant) {

                    $item->variants()->create([
                        // 'attribute_id' => $variant['attribute_id'],
                        // 'attribute_item_id' => $variant['attribute_item_id'],
                        'title' => $variant['title'],
                        'value'=>$variant['value'],
                        'price' => $variant['price'],
                        'vip_price'=>$variant['price_vip'] ?: 0,
                        'stock' => $variant['stock'],
                        'low_stock_limit' => $variant['low_stock_limit'],
                        'sku' => 'SKU-' . strtoupper(Str::random(8)),
                    ]);

                }

            }

            store_lang($item, $request, ['title', 'text', 'key_word', 'description', 'title_page', 'status'], 'create');

            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت افزوده شد');
        } catch (\Exception $e) {
            dd($e->getMessage());
            return redirect()->back()->withInput()->with('err_message', 'برای افزودن به مشکل خوردیم، مجدد تلاش کنید');
        }
    }



    public function edit($id)
    {
        $url_back = $this->controller_title('url_back');

        $item = Product::with([
            'photo',
            'gallery',
            'categories'
        ])->findOrFail($id);

        $selectedCategoryIds = $item->categories
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->toArray();

        $cats = Category::orderBy('sort')->get();

        $variants = ProductVariant::where('product_id', $id)
            ->with([
                'attribute.items',
                'attributeItem'
            ])
            ->get();

        $attributes = Attribute::where('use_in_variant', 'yes')->get();

        $brands = Brand::orderBy('sort')->get();

        $tags = Tag::orderBy('sort')->get();

        $allCategories = $cats->map(function ($cat) {
        return [
            'id' => (int) $cat->id,
            'parent_id' => $cat->parent_id ? (int) $cat->parent_id : null,
            'title' => $cat->title,
        ];
    })->values()->toArray();


        return view('admin.product.edit',compact('url_back', 'item','cats', 'brands', 'tags', 'variants', 'attributes', 'selectedCategoryIds', 'allCategories'),
            [
                'title' => $this->controller_title('edit')
            ]
        );
    }



    public function update(ProductRequest $request, $id)
    {
        $item = Product::findOrFail($id);
        try {

        $categoryIds = json_decode($request->category_ids, true) ?? [];

        $categoryIds = collect($categoryIds)
            ->map(fn($id) => (int) $id)
            ->filter()
            ->unique()
            ->values()
            ->toArray();


            Product::where('id', $id)->update([
              //  'category_id' => $request->category_id,
                'brand_id' => $request->brand,
                'title' => $request->title,
                'title_en' => $request->title_en,
                'description' => $request->text,
                'review' => $request->review,
                'seo_title'=>$request->title_page,
                'seo_description'=>$request->description,
                'seo_keywords' => $request->key_word,
                'status' => $request->status,
                'fast_shipping'=> $request->fast_shipping,
                'slug' =>$request->slug,
                'stock'=>$request->stock,
                'min_stock'=>$request->min_stock,
                'tags' => $request->tags ?? [],

            ]);

             $item->categories()->sync($categoryIds);
            //edit product

            if ($request->hasFile('photo')) {
                PhotoService::replace(
                    $item,
                    $request->photo,
                    'assets/admin/uploads/product',
                    'photo'
                );
            }

            // added gallery photos
          if ($request->hasFile('photos')) {

                PhotoService::uploadGallery(
                    $item,
                    $request->file('photos'),
                    'assets/admin/uploads/product-photos/'
                );

            }
                $variantIds = [];
                if($request->filled('variants')){

                    foreach($request->variants as $variant){

                        if(!empty($variant['id'])){

                            $variantModel = $item->variants()
                                ->where('id',$variant['id'])
                                ->first();

                            if($variantModel){

                                $variantModel->update([
                                    // 'attribute_id' => $variant['attribute_id'],
                                    // 'attribute_item_id' => $variant['attribute_item_id'],
                                    'title' => $variant['title'],
                                    'value'=>$variant['value'],
                                    'price' => $variant['price'],
                                    'vip_price' => $variant['price_vip'],
                                    'stock' => $variant['stock'],
                                    'low_stock_limit' => $variant['low_stock_limit'],
                                ]);

                                $variantIds[] = $variantModel->id;
                            }


                        }else{
                            $newVariant = $item->variants()->create([
                                'attribute_id' => $variant['attribute_id'],
                                'attribute_item_id' => $variant['attribute_item_id'],
                                'price'=>$variant['price'],
                                'vip_price'=>$variant['price_vip'],
                                'stock'=>$variant['stock'],
                                'low_stock_limit'=>$variant['low_stock_limit'],
                                'sku'=>'SKU-'.strtoupper(Str::random(8)),
                            ]);

                            $variantIds[] = $newVariant->id;
                        }
                    }

                    $item->variants()
                    ->whereNotIn('id',$variantIds)
                    ->delete();
                }



            store_lang($item, $request, ['title', 'text', 'key_word', 'description', 'title_page', 'status'], 'edit');
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت ویرایش شد');
        } catch (\Exception $e) {
            dd($e->getMessage());
            return redirect()->back()->withInput()->with('err_message', 'برای ویرایش به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function destroy($id)
    {
        $item = Product::findOrFail($id);
        try {
            $item->delete();
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت حذف شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای حذف به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function sort($id, Request $request)
    {
        $item = Product::findOrFail($id);
        try {
            $item->sort = $request->sort;
            $item->update();
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت سورت شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای سورت به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function status($id,$type,$status)
    {
         $item = Product::where('id',$id)->firstOrFail();
          try {
            $item->$type=$status;
            $item->update();
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت تغییر وضعیت شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای تغییر وضعیت به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function status_discount($id,$type,$status)
    {
         $item = Product::where('id',$id)->firstOrFail();
          try {

             $hasVipPrice = ProductVariant::where('product_id', $id)
            ->where('vip_price', '>', 0)
            ->exists();

            if($hasVipPrice && $item->status == 'active')
            {
                $item->$type=$status;
                $item->update();
                return redirect($this->controller_title('url_back'))->with('flash_message', 'درصد تخفیف روی محصول اعمال شود');
            }else{
                return redirect()->back()->withInput()->with('err_message', 'محصول مورد نظر فعال نیست و یا درصد تخفیف برای این محصول در نظر گرفته نشده');

            }
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای تغییر وضعیت درصد تخفیف به مشکل خوردیم، مجدد تلاش کنید');
        }
    }


   public function status_special_offer($id,$type,$status)
{
    $item = Product::where('id',$id)->firstOrFail();

    try {

        $hasVipPrice = ProductVariant::where('product_id', $id)
            ->where('vip_price', '>', 0)
            ->exists();

        if($hasVipPrice && $item->status == 'active')
        {
            $item->$type = $status;
            $item->update();

            return redirect($this->controller_title('url_back'))
                ->with('flash_message', 'این محصول به عنوان پیشنهاد ویژه انتخاب شد');

        } else {

            return redirect()->back()
                ->withInput()
                ->with('err_message', 'محصول مورد نظر فعال نیست یا قیمت ویژه برای هیچ مدلی ثبت نشده');

        }

    } catch (\Exception $e) {

        return redirect()->back()
            ->withInput()
            ->with('err_message', 'برای تغییر وضعیت فروش ویژه به مشکل خوردیم، مجدد تلاش کنید');
    }
}

    public function attributeValues(Request $request)
    {
        $items = AttributeItem::where('attribute_id', $request->attribute_id)
        ->orderBy('id')
        ->get();

        return response()->json($items);
    }

    //ویژگی ها


    public function product_feature($id)
    {
        $url_back = $this->controller_title('url_back');
        $product = Product::findOrFail($id);

        $attributes = Attribute::with('items')
            ->get();
        $attribut_items = ProductAttribute::where('product_id',$id)
            ->with([
                'attributeItem.attribute.items'
            ])
            ->get();

        return view('admin.product.feature',compact(
            'product',
            'attributes',
            'attribut_items',
            'url_back'
        ), [
            'title' => $this->controller_title('feature') . ' ' . $product->title
        ]);
    }
    public function product_feature_new(Request $request, $id)
    {
        try {
            ProductAttribute::create([
                'product_id' => $id,
                'attribute_id' => $request->attribute_id,
                'attribute_item_id' => $request->attribute_item_id,
                'status' => $request->status,
            ]);
            return redirect()->back()->with('flash_message', 'اطلاعات با موفقیت افزوده شد');
        } catch (\Exception $e) {
            dd($e->getMessage());
            return redirect()->back()->withInput()->with('err_message', 'برای افزودن به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function product_feature_update(Request $request, $id)
    {
        $item = ProductAttribute::findOrFail($id);
        try {
            ProductAttribute::where('id', $id)->update([
                'attribute_id' => $request->attribute_id,
                'attribute_item_id' => $request->attribute_item_id,
                'status' => $request->status,
            ]);
            return redirect()->back()->with('flash_message', 'اطلاعات با موفقیت ویرایش شد');
        } catch (\Exception $e) {
            dd($e->getMessage());
            return redirect()->back()->withInput()->with('err_message', 'برای ویرایش به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function product_feature_remove(Request $request, $id)
    {
        $item = ProductAttribute::findOrFail($id);

        try {
            $item->delete();
            return redirect()->back()->with('flash_message','اطلاعات با موفقیت حذف شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message','برای حذف به مشکل خوردیم، مجدد تلاش کنید');
        }
    }


    // comment
    public function product_comment($id)
    {
        $url_back = $this->controller_title('url_back');
        $query = ProductComment::with(['reactions','user'])
            ->where('product_id', $id);

        if (!auth()->user()->hasAnyRole(['developer', 'admin'])) {

            $query->whereHas('product', function ($q) {
                $q->where('user_id', auth()->id());
            });

        }

        $items = $query->latest()->get();
        $product=Product::where('id',$id)->firstOrFail();

        return view('admin.product.comment', compact('items','product','url_back'), ['title' => $this->controller_title('comment')]);
    }

     public function comment_status($id,$type,$status)
    {
        $item = ProductComment::where('id',$id)->firstOrFail();

          try {
            $item->$type=$status;
            $item->update();
           return redirect()->back()->with('flash_message', 'اطلاعات با موفقیت تغییر وضعیت شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای تغییر وضعیت به مشکل خوردیم، مجدد تلاش کنید');
        }
    }
//question
     public function product_question($id)
    {
         $url_back = $this->controller_title('url_back');
         $query = ProductQuestion::with(['replies','user'])
        ->whereNull('parent_id')
        ->where('product_id', $id);
        $items = $query->latest()->get();
         $product=Product::where('id',$id)->firstOrFail();

        return view('admin.product.question', compact('items','product','url_back'), ['title' => $this->controller_title('question')]);

    }

        public function question_status($id,$type,$status)
    {
        $item = ProductQuestion::where('id',$id)->firstOrFail();
          try {
            $item->$type=$status;
            $item->update();
           return redirect()->back()->with('flash_message', 'اطلاعات با موفقیت تغییر وضعیت شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای تغییر وضعیت به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function question_product(Request $request, $id)
    {

        $request->validate([
            'message' => 'required|string',
        ]);

        $product=Product::where('id',$id)->firstOrFail();

        try {

            $question = ProductQuestion::create([
                'product_id' => $product->id,
                'user_id'     => auth()->id(),
                'parent_id'   => $request->parent_id,
                'message'     => $request->message,
                'status'      => 'active',
            ]);

            return back()->with('flash_message', 'پاسخ شما با موفقیت ثبت شد');

        } catch (\Exception $e) {

            return back()->withInput()
                ->with('err_message','برای ثبت پاسخ به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

}
