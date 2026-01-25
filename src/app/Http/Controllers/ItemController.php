<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;

class ItemController extends Controller
{
    public function index()
{
    $items = Item::all();

    return view('items.index', compact('items'));
}
    public function create()
    {
    $categories = Category::all();
    return view('items.create', compact('categories'));
    }

    public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'price' => 'required|integer',
        'categories' => 'required|array',
        'condition' => 'required',
        'description' => 'required',
    ]);

    $item = Item::create([
        'user_id' => auth()->id(),
        'name' => $request->name,
        'brand_name' => $request->brand_name,
        'price' => $request->price,
        'condition' => $request->condition,
        'description' => $request->description,
    ]);

    $item->categories()->attach($request->categories);

    return redirect('/')->with('message', '出品が完了しました！');
}
}