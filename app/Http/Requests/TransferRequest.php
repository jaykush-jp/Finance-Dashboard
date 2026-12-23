<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TransferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->user()->dataOwnerId();
        $exists = fn () => Rule::exists('bank_accounts', 'id')->where('user_id', $userId);

        return [
            'from_account_id' => ['required', 'different:to_account_id', $exists()],
            'to_account_id'   => ['required', $exists()],
            'amount'          => ['required', 'numeric', 'min:0.01'],
            'fee'             => ['nullable', 'numeric', 'min:0'],
            'description'     => ['nullable', 'string', 'max:255'],
            'occurred_on'     => ['required', 'date'],
        ];
    }
}
