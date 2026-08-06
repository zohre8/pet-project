<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/admin/profile';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }


    protected function validateLogin(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);
    }
    public function login(Request $request)
    {
        $this->validateLogin($request);

        if (filter_var($request->username, FILTER_VALIDATE_EMAIL)) {
            $field = 'email';
        } elseif (is_numeric($request->username)) {
            $field = 'mobile';
        } else {
            $field = 'username';
        }

        $user = User::where($field, $request->username)->first();

        if (!$user) {
            return back()->withErrors([
                'username' => match ($field) {
                    'email' => 'این ایمیل ثبت نشده است.',
                    'mobile' => 'این شماره موبایل ثبت نشده است.',
                    'username' => 'این نام کاربری ثبت نشده است.',
                }
            ])->withInput();
        }

        $guestSessionId = session()->getId();

        if (!auth()->attempt([
            $field => $request->username,
            'password' => $request->password,
            'status' => 'active',
        ])) {

            return back()->withErrors([
                'password' => 'رمز عبور اشتباه است.'
            ])->withInput();
        }

        app(\App\Services\Cart\CartService::class)->mergeGuestCartToUser(auth()->id(), $guestSessionId);

        return redirect()->intended($this->redirectTo);
    }

    protected function credentials(Request $request)
    {
        if (filter_var($request->username, FILTER_VALIDATE_EMAIL)) {
        $field = 'email';
        } elseif (is_numeric($request->username)) {
            $field = 'mobile';
        } else {
            $field = 'username';
        }

        return [
            $field => $request->username,
            'password' => $request->password,
            'status' => 'active',
        ];
    }

}
