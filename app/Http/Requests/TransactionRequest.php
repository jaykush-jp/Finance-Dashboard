<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->user()->dataOwnerId();

        return [
            'bank_account_id' => ['required', Rule::exists('bank_accounts', 'id')->where('user_id', $userId)],
            'category_id'     => ['nullable', Rule::exists('categories', 'id')->where('user_id', $userId)],
            'type'            => ['required', Rule::in(['income', 'expense'])],
            'amount'          => ['required', 'numeric', 'min:0.01'],
            'description'     => ['nullable', 'string', 'max:255'],
            'occurred_on'     => ['required', 'date'],
            'attachment'      => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
            'tags'            => ['nullable', 'array'],
            'tags.*'          => ['string', 'max:40'],
            'priority'        => ['nullable', Rule::in(['low', 'normal', 'high'])],
            'is_recurring'    => ['nullable', 'boolean'],
            'is_important'    => ['nullable', 'boolean'],
        ];
    }
}
