<?php

namespace App\Http\Controllers\Admin\Other;

use App\Http\Controllers\Controller;
use App\Http\Requests\Other\MenuLnksRequest;
use App\Models\Landing;
use App\Models\MenuLink;
use App\Services\PhotoService;
use Illuminate\Http\Request;

class MenuLinkController extends Controller
{
    public function controller_title($type)
    {
        switch ($type)
        {
            case 'index':
                return 'صفحه فرود';
                break;
            case 'create':
                return 'افزودن';
                break;
            case 'edit':
                return 'ویرایش';
                break;
            case 'url_back':
                return route('admin.land.index');
                break;
            default:
                return '';
                break;
        }
    }
    public function __construct()
    {
        $this->middleware('permission:menu_link_list', ['only' => ['index','show']]);
        $this->middleware('permission:menu_link_create', ['only' => ['create','store']]);
        $this->middleware('permission:menu_link_edit', ['only' => ['edit','update']]);
        $this->middleware('permission:menu_link_delete', ['only' => ['destroy']]);

    }

    public function index()
    {
       $items=Landing::orderBy('id')->get();
      return view('admin.other.link.index', compact('items'), ['title' => $this->controller_title('index')]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $url_back=$this->controller_title('url_back');
        return view('admin.other.link.create', compact('url_back'), ['title' => $this->controller_title('create')]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(MenuLnksRequest $request)
    {

       try{


       $item = Landing::create([
                    'title' => $request->title,
                    'title_footer' => $request->title_footer,
                    'link'=>clean_link($request->link),
                    'footer'=> $request->footer,
                    'status' => $request->status,
                    'slug' => $request->slug,
                ]);

               // store_lang($item, $request, ['title','title_footer', 'status'], 'create');

            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت افزوده شد');

       }catch(\Exception $e){
        dd($e->getMessage());
            return redirect()->back()->withInput()->with('err_message', 'برای افزودن به مشکل خوردیم، مجدد تلاش کنید');

       }
    }

    /**
     * Display the specified resource.
     */
    public function show( $id)
    {
        $url_back=$this->controller_title('url_back');
        $item=Landing::findOrFail($id);
        return view('admin.other.link.show', compact('item','url_back'), ['title' => $this->controller_title('index')]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $url_back=$this->controller_title('url_back');
        $item=Landing::findOrFail($id);
        return view('admin.other.link.edit', compact('item','url_back'), ['title' => $this->controller_title('edit')]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MenuLnksRequest $request, $id)
    {
        $item = Landing::findOrFail($id);
        try{

            Landing::where('id', $id)->update([
                'title' => $request->title,
                'title_footer' => $request->title_footer,
                'link'=>clean_link($request->link),
                'footer'=> $request->footer,
                'status' => $request->status,
                'slug' => $request->slug,
            ]);




            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت ویرایش شد');

       }catch(\Exception $e){
        dd($e->getMessage());
            return redirect()->back()->withInput()->with('err_message', 'برای افزودن به مشکل خوردیم، مجدد تلاش کنید');

       }
    }

    public function update_landing(Request $request,$id)
    {
        $item = Landing::findOrFail($id);

         $request->validate([
            'titre' => ['required', 'string'],
            'text' => ['nullable', 'string'],
        ]);

        try{

            Landing::where('id', $id)->update([
                'titre'=>$request->titre,
                'text'=>$request->text,
                'seo_title'=>$request->title_page,
                'seo_description'=>$request->description,
                'seo_keywords'=>$request->key_word,
            ]);

              if ($request->hasFile('photo')) {
                PhotoService::replace(
                    $item,
                    $request->photo,
                    'assets/admin/uploads/landing',
                    'photo'
                );
            }

            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت ویرایش شد');

       }catch(\Exception $e){
        dd($e->getMessage());
            return redirect()->back()->withInput()->with('err_message', 'برای افزودن به مشکل خوردیم، مجدد تلاش کنید');

       }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy( $id)
    {
        $item = Landing::findOrFail($id);
        try {
            $item->delete();
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت حذف شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای حذف به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

     public function sort($id, Request $request)
    {
        $item = Landing::findOrFail($id);
        try {
            $item->sort = $request->sort;
            $item->update();
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت سورت شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای سورت به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

     public function land_status($id,$type,$status)
    {
        $item = Landing::where('id',$id)->firstOrFail();

          try {
            $item->$type=$status;
            $item->update();
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت تغییر وضعیت شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای تغییر وضعیت به مشکل خوردیم، مجدد تلاش کنید');
        }
    }
}
