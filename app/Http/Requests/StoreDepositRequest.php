<?php

namespace App\Http\Requests;

use App\Enums\OperationType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDepositRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'project_id' => [
                'required',
                'integer',
                'exists:projects,id',
                Rule::unique('balance', 'project_id')->where(function ($query) {
                    return $query->where('process', OperationType::DEPOSIT);
                }),
            ],
            'amount' => ['required', 'numeric', 'min:1'],
            'voucher_code' => ['nullable', 'string', 'exists:vouchers,code'],
        ];
    }

    public function messages(): array
    {
        return [
            'project_id.required' => 'رقم المشروع مطلوب.',
            'project_id.integer' => 'رقم المشروع يجب أن يكون رقماً صحيحاً.',
            'project_id.exists' => 'المشروع المحدد غير موجود.',
            'project_id.unique' => 'هذا المشروع لديه عملية إيداع بالفعل.',
            'amount.required' => 'المبلغ مطلوب.',
            'amount.numeric' => 'المبلغ يجب أن يكون رقماً.',
            'amount.min' => 'المبلغ يجب أن يكون أكبر من صفر.',
            'voucher_code.string' => 'كود الخصم يجب أن يكون نصاً.',
            'voucher_code.exists' => 'كود الخصم غير صحيح.',
        ];
    }
}
