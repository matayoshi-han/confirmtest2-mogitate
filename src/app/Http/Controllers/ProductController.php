<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Season;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::paginate(6);

        // ビューにデータを渡す
        return view('product', compact('products'));
    }

    public function show($productId)
    {
        // データベースから指定されたIDの商品データを取得する処理
        $products = Product::findOrFail($productId);
        $seasons = Season::findOrFail($productId);

        // 取得したデータをビューに渡す
        return view('detail', compact('products','seasons'));
    }

}
