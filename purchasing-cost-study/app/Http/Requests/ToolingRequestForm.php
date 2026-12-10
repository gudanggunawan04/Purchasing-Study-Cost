<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

final class ToolingRequestForm extends FormRequest
{
    public function rules(): array
    {
        $rules = [
            'reference' => ['required', 'string', 'max:100', 'unique:tooling_requests,reference'],
            'exchange_rate' => ['required', 'regex:/^\d{1,7}(\.\d{1,2})?$/D', 'numeric', 'gt:0'],
            'target_date' => ['nullable', 'date_format:Y-m-d'],
            'suppliers' => ['required', 'array', 'list', 'min:1', 'max:50'],
            'suppliers.*' => ['required', 'integer', 'distinct', Rule::exists('users', 'id')->where('role', User::SUPPLIER)],
            'parts' => ['required', 'array', 'list', 'min:1', 'max:20'],
            'parts.*' => ['array:kind,number,name,material,thickness,operations'],
            'parts.*.kind' => ['required', Rule::in(['NEW PART', 'COMMON PART', 'MODIFY PART'])],
            'parts.*.number' => 'required|string|max:100', 'parts.*.name' => 'required|string|max:160',
            'parts.*.material' => 'nullable|string|max:100', 'parts.*.thickness' => 'nullable|numeric|min:0|max:99999',
            'parts.*.operations' => ['required', 'array', 'list', 'min:1', 'max:60'],
            'parts.*.operations.*' => 'array:process,homeline,condition,op,detail,tool,dies,jig,cf,tonnage,height,category',
        ];
        $prefix = 'parts.*.operations.*.';
        foreach (['process', 'detail', 'tool'] as $key) {
            $rules[$prefix.$key] = 'required|string|max:150';
        }
        $rules[$prefix.'condition'] = ['required', Rule::in(['NEW', 'MODIF', 'COMMON'])];
        foreach (['homeline', 'op', 'category'] as $key) {
            $rules[$prefix.$key] = 'nullable|string|max:100';
        }
        foreach (['dies', 'jig', 'cf'] as $key) {
            $rules[$prefix.$key] = 'nullable|integer|between:0,99999';
        }
        foreach (['tonnage', 'height'] as $key) {
            $rules[$prefix.$key] = 'nullable|numeric|between:0,999999';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'reference.unique' => 'Referensi RFQ sudah digunakan. Masukkan nomor dokumen lain.',
            'suppliers.required' => 'Pilih minimal satu supplier penerima.',
            'exchange_rate.regex' => 'Isi kurs positif dengan maksimal dua angka desimal.',
            'parts.*.operations.*.detail.required' => 'Isi nama proses tooling pada setiap operasi.',
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator) {
            if (!$validator->errors()->isEmpty()) {
                return;
            }
            $operations = array_column($this->input('parts'), 'operations');
            if (array_sum(array_map('count', $operations)) > 60) {
                $validator->errors()->add('parts', 'Satu RFQ dapat memuat hingga 60 operasi.');
            }
        }];
    }
}
