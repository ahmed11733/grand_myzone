<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function viewLoginPage()
    {
        if(auth()->user())
        {
            return redirect()->route('admin.dashboard.index');
        }

        return view('admin.login.index');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'name'      => ['required', 'string', 'max:190'],
            'password'  => ['required', 'min:6']
        ]);

        $remember_me = $request->has('remember') ? true : false;

        if(auth()->attempt(['name' => $request->name, 'password' => $request->password, 'active' => 1,
            'account_type' => 'admin'], $remember_me)) {

            $user = auth()->user()->permissions;

            if($user->isEmpty()) {
                auth()->logout();
                return abort('403');
            }

            $checkHasPermissionAdvertisements =
            auth()->user()
            ->permissions()
            ->where('slug', 'like', '%advertisements%')
            ->first();

            $slug = $checkHasPermissionAdvertisements ?
                    $checkHasPermissionAdvertisements->slug :
                    $user->first()->slug;

            $route_name = substr($slug, strpos($slug, "_") + 1);

            return redirect()->route('admin.'.$route_name.'.index');
        }

        return back()->with('error', 'Invalid Credentials');
    }

    public function logout()
    {
        auth()->logout();
        return redirect()->route('admin.login');
    }
}
