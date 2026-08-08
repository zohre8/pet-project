<?php

namespace App\Http\Controllers\Admin\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\CategoryRequest;
use App\Models\Category;
use App\Models\Photo;
use App\Models\ProductCategory;
use App\Services\PhotoService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use productbon\productbon;

class CategoryController extends Controller
{
    public function controller_title($type)
    {
        switch ($type) {
            case 'index':
                return 'دسته محصولات';
                break;
            case 'create':
                return 'افزودن دسته';
                break;
            case 'edit':
                return 'ویرایش دسته';
                break;
            case 'url_back':
                return route('admin.product-category.index');
                break;
            default:
                return '';
                break;
        }
    }

    public function __construct()
    {
        $this->middleware('permission:product_category_list', ['only' => ['index', 'show']]);
        $this->middleware('permission:product_category_create', ['only' => ['create', 'store']]);
        $this->middleware('permission:product_category_edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:product_category_delete', ['only' => ['destroy']]);
        $this->middleware('permission:product_category_sort', ['only' => ['sort']]);
    }

    public function index()
    {
       // $items = Category::where('parent_id', null)->orderBy('sort')->get();
        $items = Category::with('children')
        ->whereNull('parent_id')
        ->orderBy('sort')
        ->get();
        return view('admin.product.category.index', compact('items'), ['title' => $this->controller_title('index')]);
    }



    public function show($id)
    {

    }

    public function create()
    {
        $url_back = $this->controller_title('url_back');
        $cats = Category::getTree();
        return view('admin.product.category.create', compact('url_back', 'cats'), ['title' => $this->controller_title('create')]);
    }

    public function store(CategoryRequest $request)
{
    try {
        $pageCount = Category::where('show_in_page', 'yes')->count();

        $footerCount = Category::where('show_in_footer', 'yes')->count();

        if (
            $request->show_in_page == 'yes' && $pageCount >= 6
        ) {
            return back()->with(
                'err_message',
                'حداکثر شش دسته می‌توانند در صفحه اصلی نمایش داده شوند.'
            );
        }

        if (
            $request->show_in_footer == 'yes' && $footerCount >= 4
        ) {
            return back()->with(
                'err_message',
                'حداکثر چهار دسته می‌توانند در فوتر نمایش داده شوند.'
            );
        }

        $item = Category::create([
            'parent_id' => $request->parent_id != 0 ? $request->parent_id : null,
            'title' => $request->title,
            'slug' => $request->slug,
            'show_in_menu' => $request->show_in_menu,
            'show_in_page' => $request->show_in_page,
            'show_in_footer' => $request->show_in_footer,
            'status' => $request->status,
        ]);

        if ($request->hasFile('photo')) {
            PhotoService::upload(
                $item,
                $request->photo,
                'assets/admin/uploads/product-category',
                'photo'
            );
        }

        if ($request->hasFile('icon')) {
            PhotoService::upload(
                $item,
                $request->icon,
                'assets/admin/uploads/product-category/icon',
                'icon'
            );
        }

        store_lang($item, $request, ['title', 'status'], 'create');

        return redirect($this->controller_title('url_back'))
            ->with('flash_message', 'اطلاعات با موفقیت افزوده شد');

    } catch (\Exception $e) {
        dd($e->getMessage());
    }
}
    public function edit($id)
    {
        $url_back = $this->controller_title('url_back');
        $item = Category::findOrFail($id);
        $cats = Category::getTree();
        unset($cats[$id]);
        return view('admin.product.category.edit',
        compact('url_back', 'item', 'cats'), ['title' => $this->controller_title('edit')]);
    }

    public function update(CategoryRequest $request, $id)
    {
        $item = Category::findOrFail($id);
        $pageCount = Category::where('show_in_page', 'yes')
            ->where('id', '!=', $item->id)
            ->count();

        $footerCount = Category::where('show_in_footer', 'yes')
            ->where('id', '!=', $item->id)
            ->count();
        try {

        if ($request->show_in_page == 'yes' && $pageCount >= 6) {
                return back()->with(
                    'err_message',
                    'حداکثر شش دسته می‌توانند در صفحه اصلی نمایش داده شوند.'
                );
            }

        if ($request->show_in_footer == 'yes' && $footerCount >= 3) {
                return back()->with(
                    'err_message',
                    'حداکثر چهار دسته می‌توانند در فوتر نمایش داده شوند.'
                );
            }


            Category::where('id', $id)->update([
                'parent_id' => $request->parent_id != 'father' ? $request->parent_id : null,
                'title' => $request->title,
                'show_in_menu' => $request->show_in_menu,
                'show_in_page' => $request->show_in_page,
                'show_in_footer' => $request->show_in_footer,
                'status' => $request->status,
            ]);
            //edit category
            if ($request->hasFile('photo')) {
                PhotoService::replace(
                    $item,
                    $request->photo,
                    'assets/admin/uploads/product-category',
                    'photo'
                );
            }
            if ($request->hasFile('icon')) {
                PhotoService::replace(
                    $item,
                    $request->icon,
                    'assets/admin/uploads/product-category/icon',
                    'icon'
                );
            }


            store_lang($item, $request, ['title', 'status'], 'edit');

            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت ویرایش شد');
        } catch (\Exception $e) {
            dd($e->getMessage());
            return redirect()->back()->withInput()->with('err_message', 'برای ویرایش به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function destroy($id)
    {
        $item = Category::findOrFail($id);
        try {
            if(count($item->children))
            {
                return redirect()->back()->withInput()
                ->with('err_message', 'برای حذف به مشکل خوردیم، والد دسته های دیگر است');
            }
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

    public function sort($id, Request $request)
    {
        $item = Category::findOrFail($id);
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
         $item = Category::findOrFail($id);
         try {
             if ($item->hasProductsInTree()) {
            return redirect()->back()->with(
                'err_message',
                'این دسته یا یکی از زیر دسته‌های آن دارای محصول است و امکان تغییر وضعیت وجود ندارد.'
            );
        }

            $item->$type = $status;
            $item->update();
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت تغییر وضغیت شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای سورت به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    // public function children(Request $request)
    // {
    //     return Category::where('parent_id',$request->id)
    //         ->orderBy('title')
    //         ->get();
    // }


    public function children(Request $request)
{
    $ids = $request->input('ids', []);

    if (!is_array($ids)) {
        $ids = [$ids];
    }

    return Category::whereIn('parent_id', $ids)
        ->orderBy('title')
        ->get();
}

    public function getParent($id)
    {
        $category = Category::find($id);

        return response()->json([
            'parent_id' => $category->parent_id
        ]);
    }

    public function status_filter($id,$type,$status)
    {
        $item=Category::findOrFail($id);
        $count = Category::where('show_in_page', 'yes')->where('id', '!=', $id)->count();
        try{
          if($count >=6)
            {
                return redirect()->back()->with(
                     'err_message',
                    'حداکثر شش دسته می‌توانند در صفحه اصلی نمایش داده شوند.' );
            }else{
                $item->$type =$status;
                $item->update();
                return redirect($this->controller_title('url_back'))
                ->with('flash_message', 'وضعیت نمایش در صفحه با موفقیت تغییر کرد.');
            }
        }catch(\Exception $e)
        {
           return redirect()->back()->withInput()->with('err_message','در تغییر وضعیت نمایش در صفحه اول مشکلی به وجود آمد.');

        }
    }

}
