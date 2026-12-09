<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product\Product;
use App\Models\Product\Order;
use App\Models\Product\Category;
use App\Models\Admin\Admin;
use File;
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

    public function displayCategories() {

        $allCategories = Category::select()->orderBy('id', 'desc')->get();

        return view('admins.all-categories', compact('allCategories'));
    }

    public function createCategories() {


        return view ('admins.create-categories');
    }

    public function storeCategories(Request $request) {

        $destinationPath = 'assets/img/';
        $myimage = $request->image->getClientOriginalName();
        $request->image->move(public_path($destinationPath), $myimage);

        $storeCategories = Category::crete([

            "icon" => $request->icon,
            "name" => $request->name,
            "image" => $myimage,
        ]);

        if($storeCategories) {
            return Redirect::route("categories.all")->with(['success' => 'Category created successfully']);
        }
    }
    
    public function editCategories($id) {
        
        $category = Category::find($id);
        
        return view ('admins.edit-categories', compact('category'));
    }
    
    public function updateCategories(Request $request, $id) {
    
        $category = Category::find($id);
    
        $category->update($request->all()); 

        if($category) {
            return Redirect::route("categories.all")->with(['update' => 'Category updated successfully']);
        }
    }

    public function deleteCategories($id) {
    
        $category = Category::find($id);

        if(File::exists(public_path('assets/img/' . $category->image))){
            File::delete(public_path('assets/img/' . $category->image));
        }else{
            //dd('File does not exists.');
        }
    
        $category->delete(); 

        if($category) {
            return Redirect::route("categories.all")->with(['delete' => 'Category deleted successfully']);
        }
    }

    public function displayProducts() {

        $allProducts = Product::select()->orderBy('id', 'desc')->get();

        return view('admins.all-products', compact('allProducts'));
    }
    
    public function createProducts() {
        
        $allCategories = Category::all();
        
        return view('admins.create-products', compact('allCategories'));
    }
    
    public function storeProducts(Request $request) {
        
        $destinationPath = 'assets/img/';
        $myimage = $request->image->getClientOriginalName();
        $request->image->move(public_path($destinationPath), $myimage);
        
        $storeProducts = Product::crete([
            
            "price" => $request->icon,
            "name" => $request->name,
            "description" => $request->description,
            "category" => $request->category,
            "exp_date" => $request->exp_date,
            "image"=> $myimage
        ]);
        
        if($storeProducts) {
            return Redirect::route("products.all")->with(['success' => 'Product created successfully']);
        }
    }

    public function deleteProducts($id) {
    
        $product = Product::find($id);

        if(File::exists(public_path('assets/img/' . $product->image))){
            File::delete(public_path('assets/img/' . $product->image));
        }else{
            //dd('File does not exists.');
        }
    
        $product->delete(); 

        if($product) {
            return Redirect::route("products.all")->with(['delete' => 'Product was deleted successfully']);
        }
    }
    
    public function allOrders() {
    
        $allOrders = Order::select()->orderBy('id', 'desc')->get();
    
        return view('admins.all-orders', compact('allOrders'));
    }

    public function editOrders($id) {
        
        $order = Order::find($id);
        
        return view ('admins.edit-orders', compact('order'));
    }

    public function updateOrders(Request $request, $id) {
    
        $order = Order::find($id);
    
        $order->update($request->all()); 

        if($order) {
            return Redirect::route("orders.all")->with(['update' => 'Order status has been updated successfully']);
        }
    }
}
