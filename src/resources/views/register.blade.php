@extends('all')

<style>
.error{
        color:red;
    }
</style>

@section('css')
<link rel="stylesheet" href="{{asset('css/register.css')}}">
@endsection

@section('content')
<div class="register">
  <div class="register__group">
    <div class="register__header">
        <h2>商品登録</h2>
    </div>
    <form action="/register" method='post'>
        @csrf
        <div class="name">
            <p>商品名<span class="require">必須</span></p>
            <input class="name-price" type="text" placeholder="商品名を入力" name="products[name]">
            @error('products.name')
            <p class="error">{{$errors->first('products.name')}}</p>
            @enderror
        </div>
        <div class="price">
            <p>値段<span class="require">必須</span></p>
            <input class="name-price" type="text" placeholder="値段を入力" name="products[price]">
            @error('products.price')
            <p class="error">{{$errors->first('products.price')}}</p>
            @enderror
        </div>
        <div class="image">
            <p>商品画像<span class="require">必須</span></p>
            <input class="image-select" type="file" name="products[image]" id="image">
            <label for="image">ファイルを選択</label>
            @error('products.image')
            <p class="error">{{$errors->first('products.image')}}</p>
            @enderror
        </div>
        <div class="season">
            <p>季節<span class="require">必須</span><span class="rule">複数選択可</span></p>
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
            <p>商品説明<span class="require">必須</span></p>
            <textarea name="products[description]" id="" cols="50" row="10" placeholder="商品の説明を入力"></textarea>
            @error('products.description')
            <p class="error">{{$errors->first('products.description')}}</p>
            @enderror
        </div>
  </div>
        <div class="button">
            <button class="return" type="button"  onclick="history.back()">戻る</button>
            <button class="register__button" type="submit">登録</button>
        </div>
    </form>
</div>
@endsection