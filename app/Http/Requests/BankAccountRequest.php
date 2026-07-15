<?php

namespace App\Http\Requests;

use App\Models\BankAccount;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BankAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'bank_name'       => ['required', 'string', 'max:120'],
            'logo'            => ['nullable', 'image', 'max:2048'],
            'account_holder'  => ['nullable', 'string', 'max:120'],
            'account_number'  => ['nullable', 'string', 'max:40'],
            'ifsc'            => ['nullable', 'string', 'max:20'],
            'branch'          => ['nullable', 'string', 'max:120'],
            'upi_id'          => ['nullable', 'string', 'max:80'],
            'opening_balance' => ['required', 'numeric'],
            'account_type'    => ['required', Rule::in(array_keys(BankAccount::TYPES))],
            'status'          => ['nullable', 'boolean'],
            'color'           => ['nullable', 'string', 'max:16'],
        ];
    }
}
