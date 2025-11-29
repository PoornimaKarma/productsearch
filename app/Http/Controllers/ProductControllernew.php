<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Productmodels;

class ProductControllernew extends Controller
{
        public function index(Request $request)
    {
        $query = Productmodels::query();

    
        if ($request->filled('search')) {
            $query->where('name', 'LIKE', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $products = $query->get();

      
       $categories = Productmodels::get();

        return view('/product', compact('products','categories'));
      
    }
}
