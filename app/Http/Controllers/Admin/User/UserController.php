<?php

namespace App\Http\Controllers\Admin\User;

use App\Models\User;
use App\Models\Photo;
use App\Http\Requests\User\UserRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use settingbon\settingbon;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function controller_title($type)
    {
        switch ($type)
        {
            case 'index':
                return 'کاربران دیگر';
                break;
            case 'create':
                return 'افزودن کاربر';
                break;
            case 'edit':
                return 'ویرایش کاربر';
                break;
            case 'url_back':
                return route('admin.user.index');
                break;
            default:
                return '';
                break;
        }
    }
    public function __construct()
    {
        $this->middleware('permission:user_list', ['only' => ['index','show']]);
        $this->middleware('permission:user_create', ['only' => ['create','store']]);
        $this->middleware('permission:user_edit', ['only' => ['edit','update']]);
        $this->middleware('permission:user_delete', ['only' => ['destroy']]);
        $this->middleware('permission:user_status', ['only' => ['status']]);
    }

    public function index(Request $request)
    {
        $user_id=User::role(['developer','user','admin_content'])->select('id')->get()->toArray();
        if($request->role == 'user')
        {
            $items=User::role(['user'])->where('id','!=',auth()->id())->orderByDesc('id')->get();

        }else{
            $userIds = User::role('user')->pluck('id');

            $items = User::whereNotIn('id', $userIds)->where('id', '!=', auth()->id())->latest()->get();
        }
       // $items=User::WhereNotIN('id',$user_id)->where('id','!=',auth()->id())->orderByDesc('id')->get();
        return view('admin.user.index', compact('items'), ['title' => $this->controller_title('index')]);
    }
    public function show($id)
    {

    }
    public function create()
    {
        $url_back=$this->controller_title('url_back');
        $roles=Role::whereNotIN('name',['developer'])->get();
        return view('admin.user.create',compact('url_back','roles'), ['title' => $this->controller_title('create')]);
    }
    public function store(UserRequest $request)
    {
        try {
            $user = User::create([
                'name' => $request->name,
                'username' => $request->username,
                'password' => $request->password,
                'info' => $request->info,
            ]);
            $user->assignRole($request->role_name);

            //create User photo
            if ($request->hasFile('photo')) {
                $photo = new Photo();
                $photo->type = 'photo';
                $photo->path = file_store($request->photo, 'assets/admin/uploads/setting/profile' . '/');
                $user->photo()->save($photo);
            }

            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت افزوده شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای افزودن به مشکل خوردیم، مجدد تلاش کنید');
        }
    }
    public function edit($id)
    {
        $url_back=$this->controller_title('url_back');
         $user=User::role(['developer'])->where('id',$id)->first();
         if($user)
         {
             abort(404);
         }
        $item=User::where('id',$id)->where('id','!=',auth()->id())->firstOrFail();
         $roles=Role::whereNotIN('name',['developer'])->get();

        return view('admin.user.edit',compact('url_back','item','roles'), ['title' => $this->controller_title('edit')]);
    }
    public function update(UserRequest $request,$id)
    {
        $user=User::role(['developer'])->where('id',$id)->first();
         if($user)
         {
             abort(404);
         }

        $item=User::where('id',$id)->where('id','!=',auth()->id())->firstOrFail();
        try {

            $item->name=$request->name;
            $item->username=$request->username;
            if (!blank($request->password)) {
                $item->password = $request->password;
            }
            $item->info=$request->info;
            $item->update();

            $item->syncRoles($request->role_name);

            //edit User photo
            if ($request->hasFile('photo')) {
                if($item->photo)
                {
                    if(is_file($item->photo->path))
                    {
                        File::delete($item->photo->path);
                        delete_directory($item->photo->path);
                    }
                    $item->photo->delete();
                }
                $photo = new Photo();
                $photo->type = 'photo';
                $photo->path = file_store($request->photo, 'assets/admin/uploads/setting/profile' . '/');
                $item->photo()->save($photo);
            }

            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت ویرایش شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای ویرایش به مشکل خوردیم، مجدد تلاش کنید');
        }
    }
    public function destroy($id)
    {
        $user=User::role(['developer','User','Colleague','UserApi'])->where('id',$id)->first();
         if($user)
         {
             abort(404);
         }

        $item=User::where('id',$id)->where('id','!=',auth()->id())->firstOrFail();
        try {
            $item->delete();
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت حذف شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای حذف به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

    public function status($id,$type,$status)
    {
        $user=User::role(['developer','User','Colleague','UserApi'])->where('id',$id)->first();
         if($user)
         {
             abort(404);
         }

        $item=User::where('id',$id)->where('id','!=',auth()->id())->firstOrFail();
        try {
            $item->$type=$status;
            $item->update();
            return redirect($this->controller_title('url_back'))->with('flash_message', 'اطلاعات با موفقیت تغییر وضعیت شد');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای تغییر وضعیت به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

     public function fast_login(Request $request, $id)
    {
        try {
            if(!session()->has('admin_id'))
            {
                session(['admin_id'=>auth()->id()]);
                session(['back_url'=>url()->previous()]);

                auth()->loginUsingId($id);

                return redirect('/admin/profile');
            }
            return redirect()->back()->withInput()->with('err_message', 'برای فست لاگین به مشکل خوردیم، مجدد تلاش کنید');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای فست لاگین به مشکل خوردیم، مجدد تلاش کنید');
        }
    }
    public function back_login(Request $request)
    {
        try {
            if(session()->has('admin_id'))
            {
                $url=session('back_url');
                $id=session('admin_id');

                session()->forget('back_url');
                session()->forget('admin_id');

                auth()->loginUsingId($id);
                return redirect($url);
            }
            return redirect()->back()->withInput()->with('err_message', 'برای برگشت به حساب خودم به مشکل خوردیم، مجدد تلاش کنید');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('err_message', 'برای برگشت به حساب خودم به مشکل خوردیم، مجدد تلاش کنید');
        }
    }

}
