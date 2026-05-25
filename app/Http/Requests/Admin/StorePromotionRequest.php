<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StorePromotionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'        => 'required|string|max:255',
            'content_html' => 'required|string',
            'thumbnail'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_show_home' => 'nullable|in:0,1',
            'start_date'   => 'nullable|date',
            'end_date'     => 'nullable|date|after_or_equal:start_date',
            'status'       => 'nullable|in:0,1',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'        => 'Vui lòng nhập tiêu đề khuyến mãi.',
            'title.max'             => 'Tiêu đề không được vượt quá 255 ký tự.',
            'content_html.required' => 'Vui lòng nhập nội dung khuyến mãi.',
            'end_date.after_or_equal' => 'Ngày kết thúc phải sau hoặc bằng ngày bắt đầu.',
            'thumbnail.image'        => 'Thumbnail phải là hình ảnh.',
            'thumbnail.mimes'        => 'Thumbnail chỉ hỗ trợ: jpg, jpeg, png, webp.',
            'thumbnail.max'          => 'Thumbnail không được vượt quá 2MB.',
        ];
    }
}
