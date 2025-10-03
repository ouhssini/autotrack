<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credintials = $request->validate([
            'email'    => 'email|required',
            'password' => 'string|required',
        ]);

        if (! Auth::attempt($credintials, $request->boolean('remember_me'))) {
            return back()->withInput()->withErrors([
                'email' => 'Invalid credentials',
            ]);
        }
        $request->session()->regenerate();
        return redirect()->intended('/dashboard');
    }

    public function changePasswordForm()
    {
        return view('auth.change-password');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string|current_password',
            'password'         => 'required|string|confirmed|min:8|different:current_password',
        ],
            [
                'password.different' => 'le nouveau mot de passe doit être différent de l\'ancien.',
            ]);

        Auth::user()->update([
            'password' => $request->password,
        ]);

        return redirect()->route('dashboard')->with('status', 'Password updated successfully');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
