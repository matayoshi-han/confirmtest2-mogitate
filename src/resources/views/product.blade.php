@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/product.css')}}">
@endsection

@section('header')
<div class="product-form__header">
    <h2>商品一覧</h2>
</div>
@endsection

@section('link')
<a href="" class="product__heading-btn btn">+ 商品を追加</a>
@endsection

@section('saidebar')
<div class="search-form" action="/search" method="get">
    @csrf
    <input class="search-form__name-inout" type="text" name="name" placeholder="商品名で検索">
    <div class="search-form__actions">
        <input class="search-form__search-btn btn" type="submit" value="検索">
    </div>
</div>
<div class="select-form">
    <h3 class="select-form__header">価格順で表示</h3>
    <select name="sort" id="sort">
        
    </select>
</div>
@endsection

@section('content')
<div class="product-form__group">
    @foreach($products as $product)
    <div class="product-form__item">
        <a href="">
            <img src="{{ $product->image }}" alt="{{ $product->name }}">
            <h4 class="product-form__content-list__title">{{ $product->name }}</h4>
            <p class="product-form__content-list__price">¥{{ $product->price }}</p>
        </a>
    </div>
    @endforeach
</div>
@endsection