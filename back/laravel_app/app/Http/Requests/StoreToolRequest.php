<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreToolRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1024',
            'thumbnail_path' => 'nullable|image|mimes:png,jpeg,jpg,gif,svg,webp|max:5120',
            'logo_path' => 'nullable|image|mimes:png,jpeg,jpg,svg,webp|max:5120',
            'url' => 'required|string',
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => '名前は必須です',
            'name.max' => '名前は255文字以内で入力してください',
            'description.max' => '説明は1024文字以内で入力してください',
            'thumbnail_path.max' => 'サムネイルは5MB以内で入力してください',
            'thumbnail_path.mimes' => 'サムネイルはPNG、JPEG、GIF、SVG、WEBPの画像ファイルで入力してください',
            'logo_path.max' => 'ロゴは5MB以内で入力してください',
            'logo_path.mimes' => 'ロゴはPNG、JPEG、SVG、WEBPの画像ファイルで入力してください',
            'url.required' => 'URLは必須です',
        ];
    }
    public function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'messages' => collect($validator->errors()->messages())
                    ->flatten()
                    ->toArray()
            ], 422)
        );
    }
}