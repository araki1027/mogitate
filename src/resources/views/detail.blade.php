@extends('all')

<style>
.error{
        color:red;
    }
</style>

@section('css')
<link rel="stylesheet" href="{{asset('css/detail.css')}}">
@endsection

@section('content')
<div class="detail">
  <div class="detail__group">
    <div class="deatil__header">
        <a href="/products">商品一覧</a>&gt;<p class="header__products__name">{{$detail['name'] ?? ''}}</p>
    </div>    
    <form action="/products/{productId}/update" method="post" enctype="multipart/form-data">
        @csrf
        <input type="hidden" value="{{$detail['id'] ?? ''}}" name="products[id]">
            <div class="img__group">
                @if(!empty($detail['image']))
                <img src="{{asset('storage/images/'.($detail['image'] ?? 'noimage.png'))}}" alt="">
                @endif
                <input class="image-select" type="file"name="products[image]" id="image" value="">
                <label for="image">ファイルを選択</label>
                <p class="image-tag">{{$detail['image'] ?? ''}}</p>
                @error('products.image')
                <p class="error">{{$errors->first('products.image')}}</p>
                @enderror
            </div>
        <div>
        <div class="name">
            <p>商品名</p>
            <input class="name-price" type="text" value="{{$detail['name'] ?? ''}}" name="products[name]">
            @error('products.name')
            <p class="error">{{$errors->first('products.name')}}</p>
            @enderror
        </div>
        <div class="price">
            <p>値段</p>
            <input class="name-price" type="text" value="{{$detail['price'] ?? ''}}" name="products[price]">
            @error('products.price')
            <p class="error">{{$errors->first('products.price')}}</p>
            @enderror
        </div>
        <div class="season">
            <p>季節</p>
            <div class="option">
                <input type="checkbox" name="seasons[name]" value="春">
                <p class="seasons">春</p>
                <input class="check" type="checkbox" name="seasons[name]" value="夏">
                <p class="seasons" >夏</p>
                <input class="check" type="checkbox" name="seasons[name]" value="秋">
                <p class="seasons">秋</p>                    
                <input class="check" type="checkbox" name="seasons[name]" value="冬">
                <p class="seasons">冬</p>
            </div>
            @error('seasons.name')
            <p class="error">{{$errors->first('seasons.name')}}</p>
            @enderror
        </div>
        <div class="explain">
            <p>商品説明</p>
            <textarea name="products[description]" id="" cols="50" row="10">{{$detail['description'] ?? ''}}</textarea>
            @error('products.description')
            <p class="error">{{$errors->first('products.description')}}</p>
            @enderror
        </div>
        </div>
  </div>
        <div class="button">
            <button class="return" type="button" onclick="history.back()">戻る</button>
            <button class="register__button" type="submit">変更を保存</button>
        </div>
        
    </form>  
    <form action="/products/{productId}/delete" method="post">
        @csrf
        <input type="hidden" value="{{$detail['id'] ?? ''}}" name="products[id]">
        <button class="delete" type="submit">削除</button>
    </form>
</div>
@endsection