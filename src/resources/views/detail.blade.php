@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/detail.css')}}">
@endsection

@section('content')
<div class="detail-form">
    <form action="detail" method="post">
        @csrf
        <div class="detail-form__block">
            <div class="detail-form__input-img">
                <img src="{{ $products->image }}" alt="{{ $products->name }}">
                <input type="file" name="img">
            </div>
            <div class="detail-form__input-name">
                <label class="detail-form__label" for="name">商品名</label>
                <input type="text" name="name" id="name" value="{{ $products['name'] }}">
            </div>
            <div class="detail-form__input-price">
                <label class="detail-form__label" for="price">値段</label>
                <input type="number" name="price" id="price" value="{{ $products['price'] }}">
            </div>
            <div class="detail-form__input-season">
                <label class="detail-form__label" for="season">季節</label>
                <input type="checkbox" name="name" id="name" value="{{ $seasons['name'] }}">
            </div>
        </div>
        <div class="detail-form__inputs-detail">
            <label class="detail-form__label" for="detail">商品説明</label>
            <input type="textarea" name="detail" id="detail" value="{{ $products['detail'] }}">
        </div>
        <div class="detail-form__btn-inner">
            <input class="detail-form__back-btn" type="submit" value="戻る" name="back">
            <input class="detail-form__send-btn btn" type="submit" value="変更を保存" name="send">

        </div>
    </form>
</div>
@endsection