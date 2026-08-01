<?php

namespace App\Http\Controllers\Admin\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\BrandRequest;
use App\Models\Brand;
use App\Models\Photo;
use App\Services\PhotoService;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;

class BrandController extends Controller
{
     public function controller_title($type)
    {
        switch ($type) {
            case 'index':
                return 'برندها';
                break;
            case 'create':
                return 'افزودن برند';
                break;
            case 'edit':
                return 'ویرایش برند';
                break;
            case 'url_back':
                return route('admin.product-brand.index');
                break;
            default:
                return '';
                break;
        }
    }

    public function __construct()
    {
        $this->middleware('permission:brand_list', ['only' => ['index', 'show']]);
        $this->middleware('permission:brand_create', ['only' => ['create', 'store']]);
        $this->middleware('permission:brand_edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:brand_delete', ['only' => ['destroy']]);
        $this->middleware('permission:brand_sort', ['only' => ['sort']]);
        $this->middleware('permission:brand_status', ['only' => ['status']]);
    }
    public function index()
    {
        $items=Brand::orderByDesc('id')->get();
        return view('admin.product.brand.index', compact('items'), ['title' => $this->controller_title('index')]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $url_back = $this->controller_title('url_back');
        return view('admin.product.brand.create', compact('url_back'), ['title' => $this->controller_title('index')]);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BrandRequest $request)
    {
        try{

          if($request->is_featured == 'yes' && !$request->hasFile('photo')){
            return redirect()->back()
                ->withInput()
                ->with('err_message','برای برندهای برتر حتما باید عکس قرار دهید');
        }


           $item=Brand::create([
                'title' => $request->title,
                'description'=>$request->description,
                'key_word' => $request->key_word,
                'meta_description' => $request->meta_description,
                'meta_title' => $request->meta_title,
                'slug' => $request->slug,
                'is_featured' => $request->is_featured,
                'type'=> $request->type,
                'status' => $request->status,
           ]);

            //  if ($request->hasFile('photo')) {
            //     $photo = new Photo();
            //     $photo->type = 'photo';
            //     $photo->path = file_store($request->photo, 'assets/admin/uploads/product/brand' . '/');
            //     $item->photo()->save($photo);
            // }

               if ($request->hasFile('photo')) {
                    PhotoService::upload(
                        $item,
                        $request->photo,
                        'assets/admin/uploads/product/brand',
                        'photo'
                    );
                }

            store_lang($item, $request, ['title','h1_title' ,'short_description','description', 'key_word', 'meta_description', 'meta_title', 'status'], 'create');

            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت افزوده شد');

        }catch (\Exception $e) {
            dd($e->getMessage());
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
        $url_back = $this->controller_title('url_back');
        $item = Brand::findOrFail($id);
        return view('admin.product.brand.edit', compact('item','url_back'), ['title' => $this->controller_title('index')]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BrandRequest $request, $id)
    {
        $item = Brand::findOrFail($id);
       try{

            Brand::where('id', $id)->update([
               'title' => $request->title,
                'description'=>$request->description,
                'key_word' => $request->key_word,
                'meta_description' => $request->meta_description,
                'meta_title' => $request->meta_title,
                'slug' => $request->slug,
                'is_featured' => $request->is_featured,
                'type'=> $request->type,
                'status' => $request->status,
            ]);

            if ($request->hasFile('photo')) {
                PhotoService::replace(
                    $item,
                    $request->photo,
                    'assets/admin/uploads/product/brand',
                    'photo'
                );
            }

             store_lang($item, $request, ['title','h1_title' ,'short_description','description', 'key_word', 'meta_description', 'meta_title', 'status'], 'edit');

            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت ویرایش شد');

       }catch (\Exception $e) {
        dd($e->getMessage());
            return redirect()->back()->withInput()->with('err_message', 'برای افزودن به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = Brand::findOrFail($id);
        try {
            if(count($item->products))
            {
                return redirect()->back()->withInput()
                ->with('err_message','برای حذف به مشکل خوردیم، به محصولات وصل است');

            }
            $item->delete();
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت حذف شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای حذف به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

       public function status($id,$type,$status)
    {


        $item=Brand::where('id',$id)->firstOrFail();
        try {

            if(count($item->products))
            {
                return redirect()->back()->withInput()
                ->with('err_message','برای تغییر وضعبت به مشکل خوردیم، به محصولات وصل است');

            }

            $item->$type=$status;
            $item->update();
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت تغییر وضعیت شد');
        } catch (\Exception $e) {
            dd($e->getMessage());
            return redirect()->back()->withInput()->with('err_message', 'برای تغییر وضعیت به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function sort($id, Request $request)
    {
        $item = Brand::where('id', $id)->firstOrFail();
        try {
            $item->sort = $request->sort;
            $item->update();
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت سورت شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای سورت به مشکل خوردیم، مجدد تلاش کنید');
        }
    }
}
