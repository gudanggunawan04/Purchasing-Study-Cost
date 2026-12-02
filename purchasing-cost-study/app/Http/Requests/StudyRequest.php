<?php

namespace App\Http\Requests;

use App\Rules\WorksheetImage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

final class StudyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $short = ['present', 'nullable', 'string', 'max:200'];
        $long = ['present', 'nullable', 'string', 'max:1200'];
        $money = ['nullable', 'integer', 'min:0', 'max:999999999999'];
        $part = 'document.parts.*.';
        $op = $part.'operations.*.';
        $supplier = 'document.suppliers.*.';
        $offer = $part.'offers.*.';
        $signature = 'document.signatures.*.';

        return [
            'version' => ['required', 'integer', 'min:1'],
            'document' => ['required', 'array:title,company,address,paper,budget_label,suppliers,parts,notes,signatures'],
            'document.title' => ['required', 'string', 'max:200'],
            'document.company' => ['required', 'string', 'max:200'],
            'document.address' => $long,
            'document.budget_label' => ['required', 'string', 'max:100'],
            'document.paper' => ['required', 'in:A3,A4'],
            'document.suppliers' => ['required', 'array', 'list', 'min:1', 'max:16'],
            'document.suppliers.*' => ['required', 'array:id,name,heading,date,note,decimals'],
            $supplier.'id' => ['required', 'string', 'regex:/^[a-z][a-z0-9-]{0,39}$/D', 'distinct:strict', 'not_in:constructor,prototype'],
            $supplier.'name' => ['required', 'string', 'max:80'],
            $supplier.'heading' => $short,
            $supplier.'date' => ['present', 'nullable', 'date_format:Y-m-d'],
            $supplier.'note' => $short,
            $supplier.'decimals' => ['required', 'integer', 'between:0,2'],
            'document.parts' => ['required', 'array', 'list', 'min:1', 'max:40'],
            'document.parts.*' => ['required', 'array:numbers,name,image,award,award_count,offers,operations'],
            $part.'numbers' => $long, $part.'name' => $long,
            $part.'image' => ['present', 'nullable', new WorksheetImage(true)],
            $part.'award' => ['present', 'nullable', 'string', 'max:40'],
            $part.'award_count' => ['required', 'integer', 'between:1,999'],
            $part.'offers' => ['present', 'array', 'max:16'],
            $offer.'status' => ['required', 'in:quoted,included,inactive'],
            $part.'offers.*' => ['required', 'array:status,note,before,after'],
            $offer.'note' => $short, $offer.'before' => $short, $offer.'after' => $short,
            $part.'operations' => ['required', 'array', 'list', 'min:1', 'max:100'],
            $part.'operations.*' => ['required', 'array:description,target,kind,target_note,prices'],
            $op.'description' => $short,
            $op.'kind' => ['required', 'in:standard,common,additional'],
            $op.'target' => ['present', ...$money],
            $op.'target_note' => $short,
            $op.'prices' => ['present', 'array', 'max:16'],
            $op.'prices.*' => $money,
            'document.notes' => ['present', 'array', 'list', 'max:50'],
            'document.notes.*' => ['nullable', 'string', 'max:1200'],
            'document.signatures' => ['required', 'array', 'list', 'size:4'],
            'document.signatures.*' => ['required', 'array:role,name,position,image'],
            $signature.'role' => ['required', 'in:Prepared,Checked,Approved,Acknowledge', 'distinct:strict'],
            $signature.'name' => $short, $signature.'position' => $short,
            $signature.'image' => ['present', 'nullable', new WorksheetImage()],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }
            $doc = $this->input('document');
            $ids = array_column($doc['suppliers'], 'id');
            foreach ($doc['parts'] as $index => $part) {
                $field = 'document.parts.'.$index;
                $award = $part['award'];
                if ($award !== null && (!in_array($award, $ids, true) ||
                    ($part['offers'][$award]['status'] ?? 'quoted') !== 'quoted')) {
                    $validator->errors()->add($field.'.award', 'Pemenang harus supplier aktif pada part ini.');
                }
                if (array_diff(array_keys($part['offers']), $ids)) {
                    $validator->errors()->add($field.'.offers', 'Status merujuk ke supplier yang tidak terdaftar.');
                }
                foreach ($part['offers'] as $offer) {
                    if ($offer['status'] === 'included' && !trim($offer['note'] ?? '')) {
                        $validator->errors()->add($field.'.offers', 'Isi referensi untuk penawaran gabungan, misalnya Gang AL18.');
                    }
                }
                foreach ($part['operations'] as $row => $op) {
                    if (array_diff(array_keys($op['prices']), $ids)) {
                        $validator->errors()->add($field.'.operations.'.$row, 'Harga merujuk ke supplier yang tidak terdaftar.');
                    }
                }
            }
        }];
    }

    public function document(): array
    {
        // Every object above has an allow-list. Preserve empty maps for blank worksheets.
        return $this->input('document');
    }

    public function messages(): array
    {
        return [
            'required' => 'Kolom :attribute wajib diisi.',
            'integer' => 'Kolom :attribute harus berupa bilangan bulat.',
            'date_format' => 'Tanggal :attribute harus valid (tahun-bulan-tanggal).',
            'max' => 'Nilai atau jumlah pada :attribute melebihi batas :max.',
            'min' => 'Nilai atau jumlah pada :attribute minimal :min.',
            'between' => 'Nilai :attribute harus antara :min dan :max.',
        ];
    }
}
