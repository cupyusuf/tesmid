<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Customer;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function checkout($id)
    {
        $product = Product::findOrFail($id);
        $customers = Customer::all();
        return view('products.checkout', compact('product', 'customers'));
    }
}
