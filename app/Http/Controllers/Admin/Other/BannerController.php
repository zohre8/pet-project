<?php

namespace App\Http\Controllers\Admin\Other;

use App\Http\Controllers\Controller;
use App\Http\Requests\Other\BannerRequest;
use App\Models\Banner;
use App\Models\Photo;
use App\Services\PhotoService;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;

class BannerController extends Controller
{
     public function controller_title($type)
    {
        switch ($type)
        {
            case 'index':
                return 'بنر';
                break;
            case 'create':
                return 'افزودن بنر';
                break;
            case 'edit':
                return 'ویرایش بنر';
                break;
            case 'url_back':
                return route('admin.banner.index');
                break;
            default:
                return '';
                break;
        }
    }
    public function __construct()
    {
        $this->middleware('permission:banner_list', ['only' => ['index','show']]);
        $this->middleware('permission:banner_create', ['only' => ['create','store']]);
        $this->middleware('permission:banner_edit', ['only' => ['edit','update']]);
        $this->middleware('permission:banner_delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $items=Banner::orderByDesc('id')->get();
        return view('admin.other.banner.index', compact('items'), ['title' => $this->controller_title('index')]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $url_back=$this->controller_title('url_back');
        return view('admin.other.banner.create', compact('url_back'), ['title' => $this->controller_title('create')]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BannerRequest $request)
    {
       try{

       $item = Banner::create([
                'title' => $request->title,
                'link' => $request->link,
                'type' => $request->place,
                'status' => $request->status,
            ]);


            if ($request->hasFile('photo')) {
                    PhotoService::upload(
                        $item,
                        $request->photo,
                        'assets/admin/uploads/banners',
                        'photo'
                    );
                }

                if ($request->hasFile('photo_default')) {
                    PhotoService::upload(
                        $item,
                        $request->photo_default,
                        'assets/admin/uploads/banners/default',
                        'photo_default'
                    );
                }

            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت افزوده شد');

       }catch(\Exception $e){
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
        $url_back=$this->controller_title('url_back');
        $banner=Banner::findOrFail($id);
        return view('admin.other.banner.edit', compact('banner','url_back'), ['title' => $this->controller_title('edit')]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BannerRequest $request,  $id)
    {
        $item = Banner::findOrFail($id);
        try{

        Banner::where('id', $id)->update([
                'title' => $request->title,
                'link' => $request->link,
                'status' => $request->status,

            ]);
            //edit product
              if ($request->hasFile('photo')) {
                PhotoService::replace(
                    $item,
                    $request->photo,
                    'assets/admin/uploads/banners',
                    'photo'
                );
            }
            if ($request->hasFile('photo_default')) {
                PhotoService::replace(
                    $item,
                    $request->photo_default,
                    'assets/admin/uploads/banners/default',
                    'photo_default'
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
         $item = Banner::findOrFail($id);
        try {
            $item->delete();
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت حذف شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای حذف به مشکل خوردیم، مجدد تلاش کنید');
        }
    }
}
