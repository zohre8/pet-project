<?php

namespace App\Http\Controllers\Admin\Blog;

use App\Http\Controllers\Controller;
use App\Http\Requests\Blog\BlogCategoryRequest;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class BlogCategoryController extends Controller
{
     public function controller_title($type)
    {
        switch ($type) {
            case 'index':
                return 'دسته مقالات';
                break;
            case 'create':
                return 'افزودن دسته مقاله';
                break;
            case 'edit':
                return 'ویرایش  دسته مقاله';
                break;
            case 'url_back':
                return route('admin.blog-category.index');
                break;
            default:
                return '';
                break;
        }
    }

    public function __construct()
    {
        $this->middleware('permission:blog_categor_list', ['only' => ['index', 'show']]);
        $this->middleware('permission:blog_categor_create', ['only' => ['create', 'store']]);
        $this->middleware('permission:blog_categor_edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:blog_categor_delete', ['only' => ['destroy']]);
        $this->middleware('permission:blog_categor_status', ['only' => ['status']]);
        $this->middleware('permission:blog_categor_sort', ['only' => ['sort']]);
    }
    public function index()
    {
        $items = BlogCategory::orderBy('sort')->get();
        return view('admin.blog.category.index', compact('items'), ['title' => $this->controller_title('index')]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       $url_back = $this->controller_title('url_back');
        return view('admin.blog.category.create', compact('url_back'), ['title' => $this->controller_title('create')]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BlogCategoryRequest $request)
    {
        try {
            $item = BlogCategory::create([
                'title' => $request->title,
                'slug' => $request->slug ,
                'status' => $request->status,
            ]);

            store_lang($item, $request, ['title', 'status'], 'create');
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت افزوده شد');
        } catch (\Exception $e) {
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
        $item = BlogCategory::where('id', $id)->firstOrFail();
        return view('admin.blog.category.edit', compact('url_back', 'item'), ['title' => $this->controller_title('edit')]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BlogCategoryRequest $request, string $id)
    {
       $item = BlogCategory::where('id', $id)->firstOrFail();
        try {
            BlogCategory::where('id', $id)->update([
                'title' => $request->title,
                'status' => $request->status,
            ]);
            //edit pic

            store_lang($item, $request, ['title', 'status'], 'edit');

            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت ویرایش شد');
        } catch (\Exception $e) {
            dd($e->getMessage());
            return redirect()->back()->withInput()->with('err_message', 'برای ویرایش به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $item = BlogCategory::where('id', $id)->firstOrFail();
        try {
             if($item->isUsedInBlogs())
            {
               return redirect()->back()
                ->with('err_message', 'امکان حذف این دسته وجود ندارد زیرا در مقالات استفاده شده است.');
            }
            $item->delete();
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت حذف شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای حذف به مشکل خوردیم، مجدد تلاش کنید');
        }
    }


     public function sort($id, Request $request)
    {
        $item = BlogCategory::where('id', $id)->firstOrFail();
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
       $item = BlogCategory::findOrFail($id);
         try {
             if($item->isUsedInBlogs())
            {
               return redirect()->back()
                ->with('err_message', 'امکان تغییر وضعیت این دسته وجود ندارد زیرا در مقالات استفاده شده است.');
            }

            $item->$type = $status;
            $item->update();
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت تغییر وضغیت شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای سورت به مشکل خوردیم، مجدد تلاش کنید');
        }
    }
}
