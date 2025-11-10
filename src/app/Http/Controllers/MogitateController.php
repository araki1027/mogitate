<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Season;
use App\Http\Requests\RegisterRequest;

class MogitateController extends Controller
{
    public function products(){
        $alls=Product::Paginate(6);
        return view('products' , compact('alls'));
    }

    public function register(){
        return view('register');
    }

    public function create(RegisterRequest $request){
        $products=$request->input('products');
        $seasons=$request->input('seasons');
        Product::create($products);
        Season::create($seasons);
        return redirect('/products');
    }

    public function indetail(Request $request){
        $detail=Product::find($request->id);
        return view('detail',compact('detail'));
    }

    public function update(RegisterRequest $request){
        $products=$request->input('products');
        $seasons=$request->input('seasons');
        Product::find($products['id'])->update($products);
        return redirect('/products');
    }

    public function delete(Request $request){
        $products=$request->input('products');
        Product::find($products['id'])->delete();
        return redirect('/products');
    }
}
