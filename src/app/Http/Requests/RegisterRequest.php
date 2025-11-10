<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'products.name'=>'required',
            'products.price'=>'required|integer|min:0|max:10000',
            'products.image'=>'required',
            'seasons.name'=>'required|min:1',
            'products.description'=>'required|max:120',
        ];
    }
    
    public function messages(){
        return [
            'products.name.required'=>'商品名を入力してください',
            'products.price.required'=>'値段を入力してください',
            'products.price.integer'=>'数値で入力してください',
            'products.price.min'=>'0~10000円以内で入力してください',
            'products.price.max'=>'0~10000円以内で入力してください',
            'products.image.required'=>'商品画像を登録してください',
            'products.image.mimes'=>'「png」または「jpeg」形式でアップロードしてください',
            'seasons.name.required'=>'季節を選択してください',
            'seasons.name.min'=>'季節を選択してください',
            'products.description.required'=>'商品説明を入力してください',
            'products.description.max'=>'120文字以内で入力してください',
        ];
    }
}
