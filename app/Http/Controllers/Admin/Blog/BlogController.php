<?php

namespace App\Http\Controllers\Admin\Blog;

use App\Http\Controllers\Controller;
use App\Http\Requests\Blog\BlogRequest;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\BlogComment;
use App\Models\Photo;
use App\Services\PhotoService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class BlogController extends Controller
{
    public function controller_title($type)
    {
        switch ($type) {
            case 'index':
                return 'مقالات';
                break;
            case 'create':
                return 'افزودن مقاله';
                break;
            case 'edit':
                return 'ویرایش مقاله';
                break;

            case 'comment':
                return 'نظرات کاربران ';
                break;
            case 'url_back':
                return route('admin.blog.index');
                break;
            default:
                return '';
                break;
        }
    }

    public function __construct()
    {
        $this->middleware('permission:blog_list', ['only' => ['index', 'show']]);
        $this->middleware('permission:blog_create', ['only' => ['create', 'store']]);
        $this->middleware('permission:blog_edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:blog_delete', ['only' => ['destroy']]);
        $this->middleware('permission:blog_sort', ['only' => ['sort']]);
        $this->middleware('permission:blog_status', ['only' => ['status']]);
    }

    public function index()
    {
        $items = Blog::orderBy('sort')->withCount(['comments'])->get();

        return view('admin.blog.index', compact('items'), ['title' => $this->controller_title('index')]);
    }

    public function show($id)
    {

    }

    public function create()
    {
        $url_back = $this->controller_title('url_back');
        $categories=BlogCategory::active()->orderBy('id')->get();
        return view('admin.blog.create', compact('url_back','categories'), ['title' => $this->controller_title('create')]);
    }

    public function store(BlogRequest $request)
    {
        try {
            $item = Blog::create([
                'title' => $request->title,
                'text' => $request->text,
                'excerpt' => $request->excerpt,
                'author' => $request->author,
                'category_id'=>$request->category_id,
                'seo_key_word'=>$request->seo_key_word,
                'seo_description' => $request->seo_description,
                'seo_title' => $request->seo_title,
                'status' => $request->status,
            ]);
            //create pic
              if ($request->hasFile('photo')) {
                    PhotoService::upload(
                        $item,
                        $request->photo,
                        'assets/admin/uploads/product-category',
                        'photo'
                    );
                }

            store_lang($item, $request, ['title', 'text', 'author', 'excerpt','seo_description','seo_key_word', 'seo_title', 'status'], 'create');
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت افزوده شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای افزودن به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function edit($id)
    {
        $url_back = $this->controller_title('url_back');
        $item = Blog::where('id', $id)->firstOrFail();
        $categories=BlogCategory::active()->orderBy('id')->get();

        return view('admin.blog.edit', compact('url_back', 'item','categories'), ['title' => $this->controller_title('edit')]);
    }

    public function update(BlogRequest $request, $id)
    {
        $item = Blog::where('id', $id)->firstOrFail();
        try {
            Blog::where('id', $id)->update([
                 'title' => $request->title,
                'text' => $request->text,
                'excerpt' => $request->excerpt,
                'author' => $request->author,
                'category_id'=>$request->category_id,
                'seo_key_word'=>$request->seo_key_word,
                'seo_description' => $request->seo_description,
                'seo_title' => $request->seo_title,
                'status' => $request->status,
            ]);
            //edit pic
             if ($request->hasFile('photo')) {
                PhotoService::replace(
                    $item,
                    $request->photo,
                    'assets/admin/uploads/blog',
                    'photo'
                );
            }

            store_lang($item, $request, ['title', 'text', 'author', 'excerpt','seo_description','seo_key_word', 'seo_title', 'status'], 'edit');

            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت ویرایش شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای ویرایش به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function destroy($id)
    {
        $item = Blog::where('id', $id)->firstOrFail();
        try {
            $item->delete();
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت حذف شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای حذف به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function sort($id, Request $request)
    {
        $item = Blog::where('id', $id)->firstOrFail();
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
       $item = Blog::findOrFail($id);
         try {
            $item->$type = $status;
            $item->update();
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت تغییر وضغیت شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای سورت به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function blog_comment($id)
    {
        $url_back = $this->controller_title('url_back');
        $query = BlogComment::with(['user', 'replies'])
            ->where('blog_id', $id)
            ->whereNull('parent_id');

        if (!auth()->user()->hasAnyRole(['developer', 'admin'])) {

            $query->whereHas('blog', function ($q) {
                $q->where('user_id', auth()->id());
            });

        }

        $items = $query->latest()->get();
        $blog=Blog::where('id',$id)->firstOrFail();

        return view('admin.blog.comment', compact('items','blog','url_back'), ['title' => $this->controller_title('comment')]);
    }
}
