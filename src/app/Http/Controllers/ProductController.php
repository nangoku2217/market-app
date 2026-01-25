<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    //
    public function create()
    {
        return view('products.create');
    }
    public function store(Request $request)
    {
        // 1. バリデーション（入力チェック）
        $request->validate([
            'image'       => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'category'    => 'required',
            'condition'   => 'required',
            'name'        => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'price'       => 'required|integer|min:100',
        ]);

        // 2. 画像の保存
        // storage/app/public/products フォルダに保存されます
        $imagePath = $request->file('image')->store('products', 'public');

        // 3. データベースへの保存
        Product::create([
            'user_id'     => Auth::id(), // ログイン中のユーザーID（必要に応じて）
            'image_url'   => $imagePath,
            'category'    => $request->category,
            'condition'   => $request->condition,
            'name'        => $request->name,
            'brand'       => $request->brand,
            'description' => $request->description,
            'price'       => $request->price,
        ]);

        // 4. トップページへ移動（フラッシュメッセージ付き）
        return redirect('/')->with('message', '商品を出品しました');
    }
}
