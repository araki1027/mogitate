@extends('all')

<style>
svg.w-5.h-5{
    width:30px;
    height:30px;
}
</style>

@section('css')
<link rel='stylesheet' href="{{asset('css/products.css')}}">
@endsection

@section('content')
<div class="products">
    <div class="products__header">
        <h2>商品一覧</h2>
        <form action="">
        <button class="add__button"  type ="submit" formaction="/products/register">+商品の追加</button></form>
    </div>
    <div class="main__products">
      <div class="search-area">
        <form action="">
            <input class="search__name" type="text" placeholder="商品名で検索">
            <div class="search__group">
                <button class="search" type="search">検索</button>
            </div>
            <h3>価格順で表示</h3>
            <select class="price__select" name="" id="">
                <option value="">価格で並び替え</option>
            </select>
        </form>
      </div>
      <div>
        @foreach($alls as $all)
        <form class="form" action="/products/detail/{productId}" method="post">
            @csrf
            <input type="hidden" name="id" value="{{$all['id']}}">
            <input type="hidden" name="image" value="{{$all['image']}}">
            <input type="hidden" name="name" value="{{$all['name']}}">
            <input type="hidden" name="price" value="{{$all['price']}}">
            <input type="hidden" name="description" value="{{$all['description']}}">
          <button class="products__content">
            <div>
                <div class="products-image">
                    <img src="{{asset('storage/images/'.$all['image'])}}" alt="">
                </div>
                <div class="name-price">
                    <p>{{$all['name']}}</p>
                    <p>{{$all['price']}}</p>
                </div>
            </div>
          </button>
        </form>
        @endforeach
      </div>
    </div>
    {{$alls->links()}}
</div>
@endsection