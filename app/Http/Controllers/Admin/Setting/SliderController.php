<?php

namespace App\Http\Controllers\Admin\Setting;

use App\Http\Controllers\Controller;
use App\Http\Requests\Setting\SliderRequest;
use App\Models\Slider;
use App\Models\Photo;
use App\Services\PhotoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use settingbon\settingbon;

class SliderController extends Controller
{
    public function controller_title($type)
    {
        switch ($type) {
            case 'index':
                return 'اسلایدر';
                break;
            case 'create':
                return 'افزودن اسلایدر';
                break;
            case 'edit':
                return 'ویرایش اسلایدر';
                break;
            case 'url_back':
                return route('admin.slider.index');
                break;
            default:
                return '';
                break;
        }
    }

    public function __construct()
    {
        $this->middleware('permission:slider_list', ['only' => ['index', 'show']]);
        $this->middleware('permission:slider_create', ['only' => ['create', 'store']]);
        $this->middleware('permission:slider_edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:slider_delete', ['only' => ['destroy']]);
        $this->middleware('permission:slider_status', ['only' => ['status']]);
    }

    public function index()
    {
        $items = Slider::orderBy('sort')->get();
        return view('admin.setting.slider.index', compact('items'), ['title' => $this->controller_title('index')]);
    }

    public function show($id)
    {

    }

    public function create()
    {
        $url_back = $this->controller_title('url_back');
        $sort = Slider::count() + 1;
        return view('admin.setting.slider.create', compact('url_back', 'sort'), ['title' => $this->controller_title('create')]);
    }

    public function store(SliderRequest $request)
    {
        try {
            $item = Slider::create([
                'title1' => $request->title1,
                'title2' => $request->title2,
                'text' => $request->text,
                'link' => $request->link,
                'sort' => $request->sort,
                'status' => $request->status,
            ]);

               if ($request->hasFile('photo')) {
                    PhotoService::upload(
                        $item,
                        $request->photo,
                        'assets/admin/uploads/setting/slider',
                        'photo'
                    );
                }
            //create slider


            store_lang($item, $request, ['title1', 'title2', 'text', 'status'], 'create');

            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت افزوده شد');
        } catch (\Exception $e) {
            dd($e->getMessage());
            return redirect()->back()->withInput()->with('err_message', 'برای افزودن به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function edit($id)
    {
        $url_back = $this->controller_title('url_back');
        $item = Slider::findOrFail($id);
        return view('admin.setting.slider.edit', compact('url_back', 'item'), ['title' => $this->controller_title('edit')]);
    }

    public function update(SliderRequest $request, $id)
    {
        $item = Slider::findOrFail($id);
        try {
            Slider::where('id', $id)->update([
                'title1' => $request->title1,
                'title2' => $request->title2,
                'text' => $request->text,
                'link' => $request->link,
                'sort' => $request->sort,
                'status' => $request->status,
            ]);
            //edit slider
               if ($request->hasFile('photo')) {
                PhotoService::replace(
                    $item,
                    $request->photo,
                    'assets/admin/uploads/setting/slider',
                    'photo'
                );
            }

            if ($request->hasFile('video')) {
                PhotoService::replaceVideo(
                    $item,
                    $request->file('video'),
                    'assets/admin/uploads/setting/slider'
                );
            }

            store_lang($item, $request, ['title1', 'title2', 'text', 'status'], 'edit');

            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت ویرایش شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای ویرایش به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function destroy($id)
    {
        $item = Slider::findOrFail($id);
        try {
            $item->delete();
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت حذف شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای حذف به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function status($id, $type, $status)
    {
        $item = Slider::findOrFail($id);
        try {
            $item->$type = $status;
            $item->update();
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت تغییر وضعیت شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای تغییر وضعیت به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

}
