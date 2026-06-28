<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('user.index', compact('users'));
    }

    public function showProfile()
    {
        $user = Auth::user();
        return view('user.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Bạn phải đăng nhập trước!');
        }

        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'dia_chi'       => 'nullable|string|max:255',
            'so_dien_thoai' => 'nullable|string|max:20',
            'ngay_sinh'     => 'nullable|date',
        ]);

        $user->update($data);

        return redirect()->route('user.profile')->with('success', 'Cập nhật thông tin cá nhân thành công!');
    }

    public function showAvatarForm()
    {
        $user = Auth::user();
        return view('user.avatar', compact('user'));
    }

    public function updateAvatar(Request $request)
    {
        $request->validate([
            'anh_dai_dien' => 'required|image|mimes:jpeg,png,jpg,gif|max:4096',
        ]);

        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Bạn phải đăng nhập trước!');
        }

        if ($request->hasFile('anh_dai_dien')) {
            $path = $request->file('anh_dai_dien')->store('avatars', 'public');

            if ($user->anh_dai_dien && Storage::disk('public')->exists($user->anh_dai_dien)) {
                Storage::disk('public')->delete($user->anh_dai_dien);
            }

            $user->anh_dai_dien = $path;
            $user->save();
        }

        return redirect()->back()->with('success', 'Ảnh đại diện đã được cập nhật!');
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        $authId = Auth::id();

        $baiviets = $user->baiviets()->latest('ngay_dang')->get();

        $friends = DB::table('ket_ban')
            ->join('users', function ($join) use ($user) {
                $join->on(function ($q) use ($user) {
                    $q->on('users.id', '=', 'ket_ban.user_id')
                        ->where('ket_ban.ban_be_id', '=', $user->id);
                })
                    ->orOn(function ($q) use ($user) {
                        $q->on('users.id', '=', 'ket_ban.ban_be_id')
                            ->where('ket_ban.user_id', '=', $user->id);
                    });
            })
            ->where('ket_ban.trang_thai', 'chap_nhan')
            ->select('users.id', 'users.name', 'users.username', 'users.anh_dai_dien')
            ->distinct()
            ->take(9)->get();

        if ($authId === $user->id) {
            $friendStatus = null;
        } else {
            $relation = DB::table('ket_ban')
                ->where(function ($q) use ($authId, $user) {
                    $q->where('user_id', $authId)
                        ->where('ban_be_id', $user->id);
                })
                ->orWhere(function ($q) use ($authId, $user) {
                    $q->where('user_id', $user->id)
                        ->where('ban_be_id', $authId);
                })
                ->first();

            $friendStatus = $relation->trang_thai ?? null;
        }

        return view('user.show', compact('user', 'baiviets', 'friendStatus', 'friends'));
    }

    public function updateCover(Request $request)
    {
        $request->validate([
            'anh_bia' => 'required|image|mimes:jpeg,png,jpg,gif|max:4096',
        ]);

        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Bạn phải đăng nhập trước!');
        }

        if ($request->hasFile('anh_bia')) {
            $path = $request->file('anh_bia')->store('anhbia', 'public');

            if ($user->anh_bia && Storage::disk('public')->exists($user->anh_bia)) {
                Storage::disk('public')->delete($user->anh_bia);
            }

            $user->anh_bia = $path;
            $user->save();
        }

        return back()->with('success', 'Ảnh bìa đã được cập nhật!');
    }
    public function showChangePasswordForm()
    {
        return view('auth.change-password');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|confirmed|min:6',
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->with('error', 'Mật khẩu hiện tại không đúng!');
        }

        Auth::user()->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with('success', 'Đổi mật khẩu thành công!');
    }
}
