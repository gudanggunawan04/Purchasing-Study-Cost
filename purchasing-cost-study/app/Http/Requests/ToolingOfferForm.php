<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class ToolingOfferForm extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->id === $this->route('offer')->supplier_id;
    }

    public function rules(): array
    {
        $count = count($this->route('offer')->rfq->operations());

        return [
            'revision' => 'required|integer|min:0',
            'action' => ['required', Rule::in(['draft', 'submit'])],
            'logo' => 'missing',
            'remove_logo' => 'missing',
            'lines' => ['required', 'array', 'list', 'size:'.$count],
            'lines.*' => 'required|array:price',
            'lines.*.price' => ['present', Rule::requiredIf($this->input('action') === 'submit'), 'nullable', 'regex:/^\d{1,12}(\.\d{1,2})?$/D'],
        ];
    }

    public function messages(): array
    {
        return ['lines.*.array' => 'Supplier hanya dapat mengisi harga CNY per operasi.',
            'lines.*.price.required' => 'Isi harga CNY setiap operasi sebelum mengirim. Gunakan 0 untuk operasi tanpa biaya.',
            'lines.*.price.regex' => 'Harga CNY harus positif atau nol, maksimal 12 digit dan 2 angka desimal.'];
    }
}
