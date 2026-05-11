<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Message;

class ContactUsController extends Controller
{
    public function index() {
        return view('user.contactus');
    }

    public function sendMessage(Request $request) {
        $data = $request->only('name', 'email', 'phone', 'message');

        Message::storeMessage($data);

        return redirect()->back();
    }
}
