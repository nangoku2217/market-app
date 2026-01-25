@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

@section('content')
<div class="product">

  <div class="product__tabs">
    <button class="product__tab product__tab--active">
      おすすめ
    </button>
    <button class="product__tab">
      マイリスト
    </button>
  </div>

  <div class="product__list">
    @foreach($items as $item)
      <div class="product__item">
        <img
          src="{{ $item->image ? asset('storage/' . $item->image) : asset('images/sample.png') }}"
          alt="{{ $item->name }}"
          class="product__image"
        >
        <p class="product__name">{{ $item->name }}</p>
        <p class="product__price">¥{{ number_format($item->price) }}</p>
      </div>
    @endforeach

    @if($items->isEmpty())
      <p>まだ出品された商品はありません。</p>
    @endif
  </div>

</div>
@endsection

