<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:5', 'max:255', 'regex:/^[a-zA-ZÀ-ỹ\s]+$/u'],
            'phone' => [
                'nullable',
                'string',
                'regex:/^0[0-9]{9}$/',
                Rule::unique('users', 'phone')->ignore($this->user()->id),
            ],
            'address' => ['nullable', 'string', 'max:255'],
            'province_id' => ['nullable', 'integer', 'exists:provinces,id'],
            'ward_id' => ['nullable', 'integer', 'exists:wards,id'],
            'avatar' => ['nullable', 'string', 'regex:/^data:image\/(jpeg|png|jpg|gif|webp);base64,/'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Họ và tên là bắt buộc.',
            'name.min' => 'Họ và tên phải có ít nhất 5 ký tự.',
            'name.max' => 'Họ và tên không được vượt quá 255 ký tự.',
            'name.regex' => 'Họ và tên không được chứa ký tự đặc biệt.',
            'phone.regex' => 'Số điện thoại phải có 10 số và bắt đầu bằng số 0.',
            'phone.unique' => 'Số điện thoại đã được đăng ký bởi người dùng khác',
            'address.max' => 'Địa chỉ không được vượt quá 255 ký tự.',
            'province_id.exists' => 'Tỉnh/thành phố không tồn tại.',
            'ward_id.exists' => 'Phường/xã không tồn tại.',
            'avatar.regex' => 'Avatar phải là hình ảnh hợp lệ (jpeg, png, jpg, gif, webp).',
        ];
    }
}
