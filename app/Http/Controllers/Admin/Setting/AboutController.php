<?php

namespace App\Http\Controllers\Admin\Setting;

use App\Models\About;
use App\Http\Requests\Setting\AboutRequest;
use App\Http\Controllers\Controller;
use App\Models\Photo;
use App\Services\PhotoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

use Spatie\Permission\Models\Permission;
class AboutController extends Controller
{
    public function controller_title($type)
    {
        switch ($type)
        {
            case 'index':
                return 'درباره ما';
                break;
            case 'create':
                return 'افزودن  ندارد';
                break;
            case 'edit':
                return 'ویرایش درباره ما';
                break;
            case 'url_back':
                return route('admin.about.index');
                break;
            default:
                return '';
                break;
        }
    }
    public function __construct()
    {
        $this->middleware('permission:about_list', ['only' => ['index','show']]);
        $this->middleware('permission:about_edit', ['only' => ['edit','update']]);
    }

    public function index()
    {
        $items=About::orderBy('id')->get();
        return view('admin.setting.about.index', compact('items'), ['title' => $this->controller_title('index')]);
    }
    public function show($id)
    {

    }
    public function create()
    {

    }
    public function store(SliderRequest $request)
    {

    }
    public function edit($id)
    {
        $url_back=$this->controller_title('url_back');
        $item=About::findOrFail($id);
        return view('admin.setting.about.edit',compact('url_back','item'), ['title' => $this->controller_title('edit')]);
    }
    public function update(AboutRequest $request,$id)
    {
        $item=About::findOrFail($id);
        try {
            About::where('id',$id)->update([
                'title' => $request->title,
                'text' => $request->text,
                'text1' => $request->text1,
                'text2' => $request->text2,
                'text3' => $request->text3,
            ]);

              if ($request->hasFile('photo')) {
                PhotoService::replace(
                    $item,
                    $request->photo,
                    'assets/admin/uploads/setting/about',
                    'photo'
                );
            }

                if ($request->hasFile('video')) {
                if ($item->video) {
                    if (is_file($item->video->path)) {
                        File::delete($item->video->path);
                        delete_directory($item->video->path);
                    }
                    $item->video->delete();
                }
                $photo = new Photo();
                $photo->type = 'video';
                $photo->path = video_store($request->video, 'assets/admin/uploads/setting/about/video' . '/');
                $item->video()->save($photo);
            }


            store_lang($item,$request,['title','text','text1','text2','text3'],'edit');
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت ویرایش شد');
        } catch (\Exception $e) {
          
            return redirect()->back()->withInput()->with('err_message', 'برای ویرایش به مشکل خوردیم، مجدد تلاش کنید');
        }
    }
    public function destroy($id)
    {

    }
}
