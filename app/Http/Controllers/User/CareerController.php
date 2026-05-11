<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Career;
use App\Models\Application;

class CareerController extends Controller
{
    public function index() {
        $careers = Career::fetchPositions();

        return view('user.careers', compact('careers'));
    }

    public function submitApplication(Request $request) {
        $file = $request->file('resume');
        $filename = $file->getClientOriginalName();
        $path = $file->storeAs('uploads', $filename, 'public');

        $data = $request->only('firstname', 'lastname', 'email', 'contact', 'position', 'introduction');
        $data['resume'] = $path;

        $careers = Application::addApplication($data);

        return redirect()->route('user_careers');
    }
}
