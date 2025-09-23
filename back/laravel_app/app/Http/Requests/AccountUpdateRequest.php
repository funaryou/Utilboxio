<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AccountUpdateRequest extends FormRequest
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
            'name' => 'required|string|max:32',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];
    }
    public function messages(): array
    {
        return [
            'name.required' => '名前は必須です',
            'name.max' => '名前は32文字以内で入力してください',
            'icon.image' => 'アイコンは画像ファイルで入力してください',
            'icon.mimes' => 'アイコンはjpeg,png,jpg,gif,svg形式で入力してください',
            'icon.max' => 'アイコンは2048キロバイト以内で入力してください',
        ];
    }
}
