<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'Mobile_Number' => ['required'],
            'password' => ['required', 'string']
        ]);

        $mobilenumber = $request['Mobile_Number'];

        $user = User::where('Mobile_Number','=',$mobilenumber)->first();

        if(!empty($user))
        {
            if($user->Mobile_Number && Hash::check($request->password, $user->password))
            {
                if(Auth::attempt($credentials))
                {
                    $request->session()->regenerate();

                    return redirect()->intended(route('schedule'))->with('success', 'Welcome Back, '.Auth::user()->Name);
                }
            }
        }
        return redirect()->back()->withErrors([
            'Mobile_Number' => 'The provided credentials do not match our records'
        ])->onlyInput('Mobile_Number');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->regenerate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function passwordResetindex()
    {
        return view('auth.reset-password');
    }


    public function resetPassword(Request $request)
    {
        $request->validate([
            'Mobile_Number' => 'required',
            'old_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $user = User::where('Mobile_Number','=', $request->Mobile_Number)->first();

        if (!$user) {
            return back()->withErrors([
                'Mobile_Number' => 'Mobile number not found.'
            ])->withInput();
        }

        // Check old password
        if (!Hash::check($request->old_password, $user->password)) {
            return back()->withErrors([
                'old_password' => 'Old password is incorrect.'
            ])->withInput();
        }

        // Update password
        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->route('login')
            ->with('success', 'Password reset successfully.');
    }

}
