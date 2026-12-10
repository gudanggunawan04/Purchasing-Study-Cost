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
            'logo' => 'nullable|image|mimes:png,jpg,jpeg|max:512|dimensions:max_width=2000,max_height=2000',
            'remove_logo' => 'nullable|boolean',
            'lines' => ['required', 'array', 'list', 'size:'.$count],
            'lines.*' => 'required|array:dies,jig,cf,tonnage,height,category,price',
            'lines.*.price' => [Rule::requiredIf($this->input('action') === 'submit'), 'nullable', 'regex:/^\d{1,12}(\.\d{1,2})?$/D'],
            'lines.*.dies' => 'nullable|integer|between:0,99999', 'lines.*.jig' => 'nullable|integer|between:0,99999',
            'lines.*.cf' => 'nullable|integer|between:0,99999', 'lines.*.height' => 'nullable|numeric|between:0,999999',
            'lines.*.tonnage' => 'nullable|numeric|between:0,999999', 'lines.*.category' => 'nullable|string|max:100',
        ];
    }

    public function messages(): array
    {
        return ['lines.*.price.required' => 'Isi harga CNY setiap operasi sebelum mengirim. Gunakan 0 untuk operasi tanpa biaya.',
            'lines.*.price.regex' => 'Harga CNY harus positif atau nol, maksimal 12 digit dan 2 angka desimal.'];
    }
}
