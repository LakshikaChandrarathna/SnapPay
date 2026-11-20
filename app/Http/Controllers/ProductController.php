<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// Assuming you have these models. Uncomment if you use them:
// use App\Models\Product;
// use App\Models\Brand;
// use App\Models\Category;
// use App\Models\Unit;

class ProductController extends Controller
{
    // Display all products
    public function allproduct()
    {
        // $products = Product::latest()->get(); // Fetch products if model exists
        
        return view('products.allproduct'); // maps to resources/views/products/index.blade.php
    }

    
    public function addproduct()
    {
        // $products = Product::latest()->get(); // Fetch products if model exists
        
        return view('products.addproducts'); // maps to resources/views/products/index.blade.php
    }

    // Display product brands management page
    public function brands()
    {
        // $brands = Brand::all();
        
        return view('products.brands'); // maps to resources/views/products/brands.blade.php
    }

    // Display product categories management page
    public function categories()
    {
        // $categories = Category::all();
        
        return view('products.categories'); // maps to resources/views/products/categories.blade.php
    }

    // Display barcode printing page
    public function printbarcodes()
    {
        return view('products.printbarcodes'); // maps to resources/views/products/print_barcodes.blade.php
    }

    // Display measurement units page (e.g., kg, pcs, liters)
    public function units()
    {
        // $units = Unit::all();
        
        return view('products.units'); // maps to resources/views/products/units.blade.php
    }
}