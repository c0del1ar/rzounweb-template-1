<?php

namespace App\Http\Controllers;

use App\Models\Teamate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.index');
    }

    public function login(Request $request)
    {
        if ($request->isMethod('post')) {
            $credentials = $request->only('name', 'password');

            if (Auth::guard('admin')->attempt($credentials)) {
                return redirect()->intended('/' . config('app.admin_pfx') . '/dashboard');
            } else {
                return redirect()->back()->withErrors(['name' => 'Invalid credentials']);
            }
        }

        if (Auth::guard('admin')->check()) {
            return redirect()->intended('/' . config('app.admin_pfx') . '/dashboard');
        }
        return view('admin.login');
    }

    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect('/');
    }

    public function profile(Request $request)
    {
        $user = Auth::guard('admin')->user();

        if (request()->isMethod('post')) {
            $data = request()->validate([
                'name' => 'required|string|max:255',
                'bio' => 'nullable|string',
                'email' => 'required|string|email|max:255',
                'avatar' => 'nullable|image|mimes:jpeg,jpg,png,gif,webp|max:2048',
            ]);

            if ($request->hasFile('avatar')) {
                $path = $request->file('avatar')->store('img/avatars', 'public');
                $data['avatar'] = $path;
            }

            $userModel = new User();
            $userModel->where('id', $user->id)->update(array_filter($data));

            return redirect()->back()->with('success', 'Profile updated successfully');
        }

        return view('admin.profile', compact('user'));
    }

    public function change_password()
    {
        $user = Auth::guard('admin')->user();

        $data = request()->validate([
            'old_password' => 'required|string',
            'password' => 'required|string|confirmed',
        ]);

        if (Hash::check($data['old_password'], $user->password)) {
            $user->password = Hash::make($data['password']);
            User::where('id', $user->id)->update(['password' => $user->password]);
            return redirect()->back()->with('success', 'Password changed successfully');
        } else {
            return redirect()->back()->withErrors(['old_password' => 'Old password is incorrect']);
        }
    }

    public function addTeamUser(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = request()->validate([
                'name' => 'required|string|max:255',
                'title' => 'required|string|max:255',
                'avatar' => 'required|image|mimes:jpeg,jpg,png,gif,webp|max:324',
            ]);

            if ($request->hasFile('avatar')) {
                $path = $request->file('avatar')->store('img/avatars', 'public');
                $data['avatar'] = $path;
            }

            $user = new Teamate();
            $user->name = $data['name'];
            $user->title = $data['title'];
            $user->avatar = $data['avatar'];
            $user->save();

            return redirect()->back()->with('success', 'Team user added successfully');
        }

        return view('admin.teamate', [
            'teamates' => Teamate::all()
        ]);
    }

    public function deleteTeamUser($id)
    {
        Teamate::where('id', $id)->delete();
        return redirect()->back()->with('success', 'Team user deleted successfully');
    }
}
