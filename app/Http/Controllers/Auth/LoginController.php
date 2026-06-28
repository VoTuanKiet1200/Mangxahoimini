<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use \App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;


class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {

        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required'],
        ]);

        $user = User::where('username', $credentials['username'])->first();

        if (!$user) {
            return back()->withErrors([
                'username' => 'Tài khoản không tồn tại.',
            ]);
        }

        if ($user->trang_thai === 'vo_hieu') {
            return back()->withErrors([
                'username' => 'Tài khoản của bạn đã bị vô hiệu hóa. Vui lòng liên hệ quản trị viên.',
            ]);
        }

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Chào mừng quản trị viên!');
            } else {
                return redirect()->intended(route('trangchu'))->with('success', 'Đăng nhập thành công!');
            }
        }

        return back()->withErrors([
            'username' => 'Sai tài khoản hoặc mật khẩu.',
        ]);
    }


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    protected function username()
    {
        return 'username';
    }

    public function getGoogleLogin()
    {
        return Socialite::driver('google')->redirect();
    }

    public function getGoogleCallback()
    {
        try {
            $user = Socialite::driver('google')
                ->setHttpClient(new \GuzzleHttp\Client(['verify' => false]))
                ->stateless()
                ->user();
        } catch (Exception $e) {
            return redirect()->route('trangchu')->with('warning', 'Lỗi xác thực. Xin vui lòng thử lại!');
        }

        $existingUser = User::where('email', $user->email)->first();
        if ($existingUser) {
            Auth::login($existingUser, true);
            return redirect()->route('trangchu');
        } else {
            $newUser = User::create([
                'name' => $user->name,
                'email' => $user->email,
                'username' => Str::before($user->email, '@'),
                'password' => Hash::make('meta@2025'),
            ]);

            Auth::login($newUser, true);
            return redirect()->route('trangchu');
        }
    }
    public function facebookRedirect()
    {
        return Socialite::driver('facebook')->redirect();
    }

    public function facebookCallback()
    {
        try {
            $fbUser = Socialite::driver('facebook')
                ->setHttpClient(new \GuzzleHttp\Client(['verify' => false]))
                ->stateless()
                ->user();
        } catch (\Exception $e) {
            return redirect()->route('login')
                ->with('warning', 'Lỗi xác thực Facebook. Vui lòng thử lại!');
        }

        $email = $fbUser->getEmail();

        if (!$email) {
            return redirect()->route('login')
                ->with('warning', 'Tài khoản Facebook không cung cấp email, không thể đăng nhập.');
        }

        $existingUser = User::where('email', $email)->first();

        if ($existingUser) {
            Auth::login($existingUser, true);
            return redirect()->route('trangchu')
                ->with('success', 'Đăng nhập bằng Facebook thành công!');
        } else {
            $username = Str::before($email, '@');

            $newUser = User::create([
                'name'     => $fbUser->getName() ?? 'Facebook User',
                'email'    => $email,
                'username' => $username,
                'password' => Hash::make('meta@2025'),
            ]);

            Auth::login($newUser, true);
            return redirect()->route('trangchu')
                ->with('success', 'Đăng ký/đăng nhập bằng Facebook thành công!');
        }
    }
}
