<?php

namespace App\Http\Requests;

use App\Models\StoryAccessEmailOtp;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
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
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $normalized = mb_strtolower(trim((string) $value));

                    $reservedByVerifiedStoryUser = StoryAccessEmailOtp::query()
                        ->whereRaw('LOWER(email) = ?', [$normalized])
                        ->whereHas('user', fn ($q) => $q->whereNotNull('email_verified_at'))
                        ->exists();

                    if ($reservedByVerifiedStoryUser) {
                        $fail('Email này đã được đăng ký.');
                    }
                },
            ],
            'phone' => ['required', 'string', 'regex:/^0[0-9]{9}$/', 'unique:users,phone'],
            'password' => ['required', Password::defaults()],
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
            'email.required' => 'Email là bắt buộc.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email này đã được sử dụng.',
            'phone.required' => 'Số điện thoại là bắt buộc.',
            'phone.regex' => 'Số điện thoại phải có 10 số và bắt đầu bằng số 0.',
            'phone.unique' => 'Số điện thoại đã được đăng ký bởi người dùng khác',
            'password.required' => 'Mật khẩu là bắt buộc.',
        ];
    }
}
