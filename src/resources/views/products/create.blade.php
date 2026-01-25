@extends('layouts.app')

@section('content')
<div class="product-listing-container">
    <h2 class="page-title">商品の出品</h2>

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label class="label-main">商品画像</label>
            <div class="image-upload-area">
                <input type="file" name="image" id="image-upload" hidden accept="image/*">
                <label for="image-upload" class="image-upload-button">画像を選択する</label>
            </div>
            @error('image') <span class="error">{{ $message }}</span> @enderror
        </div>

        <hr class="divider">

        <div class="form-section">
            <h3 class="section-title">商品の詳細</h3>
            
            <label class="label-main">カテゴリー</label>
            <div class="category-grid">
                @php
                    $categories = ['ファッション', '家電', 'インテリア', 'レディース', 'メンズ', 'コスメ', '本', 'ゲーム', 'スポーツ', 'キッチン', 'ハンドメイド', 'アクセサリー', 'おもちゃ', 'ベビー・キッズ'];
                @endphp
                @foreach($categories as $category)
                    <div class="category-item">
                        <input type="radio" name="category" value="{{ $category }}" id="cat-{{ $loop->index }}" class="category-input">
                        <label for="cat-{{ $loop->index }}" class="category-label">{{ $category }}</label>
                    </div>
                @endforeach
            </div>
            @error('category') <span class="error">{{ $message }}</span> @enderror

            <label class="label-main">商品の状態</label>
            <div class="select-wrapper">
                <select name="condition" class="form-control">
                    <option value="" selected disabled>選択してください</option>
                    <option value="良好">良好</option>
                    <option value="目立った傷や汚れなし">目立った傷や汚れなし</option>
                    <option value="やや傷や汚れあり">やや傷や汚れあり</option>
                    <option value="状態が悪い">状態が悪い</option>
                </select>
            </div>
            @error('condition') <span class="error">{{ $message }}</span> @enderror
        </div>

        <hr class="divider">

        <div class="form-section">
            <h3 class="section-title">商品名と説明</h3>
            
            <label class="label-main">商品名</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}">
            @error('name') <span class="error">{{ $message }}</span> @enderror

            <label class="label-main">ブランド名</label>
            <input type="text" name="brand" class="form-control" value="{{ old('brand') }}">

            <label class="label-main">商品の説明</label>
            <textarea name="description" rows="5" class="form-control">{{ old('description') }}</textarea>
            @error('description') <span class="error">{{ $message }}</span> @enderror
        </div>

        <hr class="divider">

        <div class="form-section">
            <h3 class="section-title">販売価格</h3>
            <label class="label-main">販売価格</label>
            <div class="price-input-group">
                <span class="currency-symbol">¥</span>
                <input type="number" name="price" class="form-control price-input" value="{{ old('price') }}">
            </div>
            @error('price') <span class="error">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="btn-submit">出品する</button>
    </form>
</div>
@endsection