<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Message;

class AdminController extends Controller
{
    public function index() {
        return view('admin.admin');
    }

    public function login() {
        Auth::logout();

        return view('admin.login');
    }

    public function loginUser(Request $request) {
        $credentials = $request->only('username', 'password');

        if(Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route('admin_dashboard');
        } else {
            return redirect()->back();
        }
    }

    public function careers() {
        return "careers";
    }

    public function posts() {
        return "posts";
    }

    public function messages() {
        $messages = Message::fetchMessages();

        return view('admin.messages', compact('messages'));
    }

    public function logout() {
        Auth::logout();

        return redirect()->route('login');
    }
}
