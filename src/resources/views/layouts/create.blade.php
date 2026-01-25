{{-- resources/views/items/create.blade.php --}}
@extends('layouts.app')

@section('content')
<h2>商品出品</h2>

<form action="/items" method="POST" enctype="multipart/form-data">
  @csrf

  <div>
    <label>商品名</label>
    <input type="text" name="name">
  </div>

  <div>
    <label>商品説明</label>
    <textarea name="description"></textarea>
  </div>

  <div>
    <label>価格</label>
    <input type="number" name="price">
  </div>

  <div>
    <label>商品画像</label>
    <input type="file" name="image">
  </div>

  <button type="submit">出品する</button>
</form>
@endsection
