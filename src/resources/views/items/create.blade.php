@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/sell.css') }}">
@endsection

@section('content')
<div class="sell-container">
    <h2>商品の出品</h2>

    <form action="{{ route('item.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
            <div class="form-group">
                <label>商品画像</label>
                    <div style="border: 2 dashed #ccc; padding: 40px; text-align: center; margin-bottom: 20px;">
                        <input type="file" name="image" id="image" style="display: none;">
                            <label for="image" style="color: #ff5a5f; border: 1px solid #ff5a5f; padding: 5px 15px; cursor: pointer; border-radius: 4px;">
                                画像を選択する
                            </label>
                    </div>
            </div>
        <div class="form-group">
            <label for="name">商品名</label>
            <input type="text" name="name" id="name" class="form-control">
        </div>
        <div class="form-group">
            <label>カテゴリー（複数選択可）</label>
            <div class="category-group" style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 10px;">
                @foreach($categories as $category)
                    <label class="category-label">
                        <input type="checkbox" name="categories[]" value="{{ $category->id }}" style="display: none;">
                        <span class="category-chip">{{ $category->name }}</span>
                    </label>
                @endforeach
            </div> </div> <div class="form-group" style="margin-top: 20px;">
            <label for="condition">商品の状態</label>
            <select name="condition" id="condition" class="form-control">
                <option value="" selected disabled>選択してください</option>
                <option value="良好">良好</option>
                <option value="目立った傷や汚れなし">目立った傷や汚れなし</option>
                <option value="やや傷や汚れあり">やや傷や汚れあり</option>
                <option value="状態が悪い">状態が悪い</option>
            </select>
        </div>
        <p class="section-title">商品名と説明</p>

        <div class="form-group">
            <label for="brand_name">ブランド名</label>
            <input type="text" name="brand_name" id="brand_name" class="form-control">
        </div>

        <div class="form-group">
            <label for="description">商品の説明</label>
            <textarea name="description" id="description" rows="5" class="form-control"></textarea>
        </div>

        <p class="section-title">販売価格</p>

        <div class="form-group price-input-container">
            <label for="price">販売価格</label>
            <div style="position: relative;">
                <span style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); font-weight: bold;">¥</span>
                <input type="number" name="price" id="price" class="form-control" style="padding-left: 35px;" placeholder="0">
            </div>
        </div>

        <button type="submit" class="submit-btn">出品する</button>
    </form>
</div>
@endsection