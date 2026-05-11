<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Application;
use App\Models\Career;

class CareerController extends Controller
{
    public function index() {
        $careers = Career::fetchPositions();

        return view('admin.careers', compact('careers'));
    }

    public function addPosition() {
        $categories = DB::table('careers_category')->get();

        return view('admin.add_careers', compact('categories'));
    }

    public function storePosition(Request $request) {
        $data = $request->only('position', 'category', 'description', 'qualifications');

        $add = Career::storePosition($data);

        if($add) {
            return redirect()->route('admin_careers');
        } else {
            return redirect()->back();
        }
    }

    public function editPosition($id) {
        $career = Career::fetchPosition($id);
        $categories = DB::table('careers_category')->get();
        $applications = Application::getApplicationsByPosition($id);
        
        if(count($career) != 0) {
            $position = $career[0];

            return view('admin.edit_career', compact('position', 'categories', 'applications'));
        } else {
            return redirect()->route('admin_careers');
        }
    }

    public function updatePosition(Request $request, $id) {
        $data = $request->only('position', 'category', 'description', 'qualifications');

        $career = Career::updatePosition($id, $data);

        return redirect()->route('admin_careers');
    }

    public function deletePosition($id) {
        $career = Career::deletePosition($id);

        return redirect()->route('admin_careers');
    }
}
