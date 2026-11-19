<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product\Product;
use App\Models\Product\Order;
use App\Models\Product\Category;
use App\Models\Admin\Admin;

use Redirect;
use Illuminate\Support\Facades\Hash;

class AdminsController extends Controller
{
    public function login() {
        return view('admins.login');
    }

    public function verifyLogin(Request $request) {
        
        $remember_me = $request->has('remember_me') ? true : false;

        if (auth()->guard('admin')->attempt([
            'email' => $request->input('email'),
            'password' => $request->input('password')], $remember_me)) {
                return redirect()->route('admins.dashboard');
            }
        return redirect()->back()->with(['error' => 'Error logging in']);
    }

    public function index() {

        $productsCount = Product::select()->count();
        $ordersCount = Order::select()->count();
        $categoriesCount = Category::select()->count();
        $adminsCount = Admin::select()->count();

        return view('admins.index', compact('productsCount', 'ordersCount', 'categoriesCount', 'adminsCount'));
    }
    
    public function displayAdmins() {

        $allAdmins = Admin::all();

        return view('admins.all-admins', compact('allAdmins'));
    }

    public function createAdmins() {

    

        return view('admins.create-admin');
    }

    public function storeAdmins(Request $request) {

        $storeAdmin = Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        if($storeAdmin)
            return Redirect::route("admins.all")->with(['success' => 'Admin has been created successfully']);
        
    }

}
