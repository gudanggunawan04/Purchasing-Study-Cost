<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

final readonly class WorksheetImage implements ValidationRule
{
    public function __construct(private bool $allowReference = false) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($this->allowReference && is_string($value) && preg_match('~^parts/part-[1-7]\.jpg$~D', $value)) {
            return;
        }

        if (!is_string($value) || strlen($value) > 200000 ||
            !preg_match('~^data:image/(jpeg|png);base64,([A-Za-z0-9+/=]+)$~D', $value, $matches)) {
            $fail('Gunakan gambar JPG atau PNG yang dipilih melalui formulir.');
            return;
        }

        $bytes = base64_decode($matches[2], true);
        $info = $bytes === false ? false : @getimagesizefromstring($bytes);
        if (!$info || $info['mime'] !== 'image/'.$matches[1] || $info[0] > 1500 || $info[1] > 1500) {
            $fail('Isi atau ukuran gambar tidak valid.');
        }
    }
}
