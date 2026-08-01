<?php

namespace App\Http\Controllers\Admin\Product;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
        public function controller_title($type)
    {
        switch ($type) {
            case 'index':
                return 'تگ ها';
                break;
            case 'create':
                return 'افزودن تگ';
                break;
            case 'edit':
                return 'ویرایش تگ';
                break;
            case 'url_back':
                return route('admin.tag.index');
                break;
            default:
                return '';
                break;
        }
    }

       public function __construct()
    {
        $this->middleware('permission:tag_list', ['only' => ['index', 'show']]);
        $this->middleware('permission:tag_create', ['only' => ['create', 'store']]);
        $this->middleware('permission:tag_edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:tag_delete', ['only' => ['destroy']]);
        $this->middleware('permission:tag_sort', ['only' => ['sort']]);
        $this->middleware('permission:tag_status', ['only' => ['status']]);
    }

    public function index()
    {
        $items=Tag::orderByDesc('sort')->get();
        return view('admin.product.tag.index',compact('items'), ['title' => $this->controller_title('index')]);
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

          $item=Tag::create([
            'title'=>$request->word,
            'description'=>$request->description,
            // 'slug'=>generateSlug($request->title),
            'slug'=>$request->slug,
            'status'=>$request->status
          ]);

         store_lang($item, $request, ['title','description','status'], 'create');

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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $item=Tag::findOrFail($id);
        try{

           Tag::where('id',$id)->update([
            'title'=>$request->title,

            // 'description'=>$request->description,
            'status'=>$request->status
           ]);

         store_lang($item, $request, ['title','description','status'], 'create');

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
         $item = Tag::findOrFail($id);
        try {

            if ($item->isUsedInProducts()) {
                return redirect()->back()
                    ->with('err_message', 'امکان حذف این تگ وجود ندارد زیرا در محصولات استفاده شده است.');
            }

            $item->delete();
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت حذف شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای حذف به مشکل خوردیم، مجدد تلاش کنید');
        }
    }


    public function status($id,$type,$status)
    {
      $item=Tag::where('id',$id)->firstOrFail();
      //dd($type == 'status' && $item->status != $status && $item->isUsedInProducts());
      try{
           if ($type == 'status' && $item->status != $status && $item->isUsedInProducts()) {
                return redirect()->back()
                ->with('err_message', 'امکان تغییر وضعیت این تگ وجود ندارد زیرا در محصولات استفاده شده است.');
            }

        $item->$type=$status;
        $item->update();
        return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت تغییر وضعیت شد');
      }  catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای حذف به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function sort($id, Request $request)
    {
       $item=Tag::where('id',$id)->firstOrFail();
       try{
          $item->sort =$request->sort;
          $item->update();
          return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت سورت شد');
       } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای حذف به مشکل خوردیم، مجدد تلاش کنید');
        }
    }
}
