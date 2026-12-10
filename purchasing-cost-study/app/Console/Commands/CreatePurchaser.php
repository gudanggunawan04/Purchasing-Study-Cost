<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

final class CreatePurchaser extends Command
{
    protected $signature = 'purchasing:user';
    protected $description = 'Buat akun Purchasing untuk portal quotation';

    public function handle(): int
    {
        $name = trim((string) $this->ask('Nama pengguna Purchasing'));
        $email = strtolower(trim((string) $this->ask('Email untuk masuk')));
        $password = (string) $this->secret('Kata sandi (12–72 karakter)');
        $validator = Validator::make(compact('name', 'email', 'password'), [
            'name' => 'required|string|max:150', 'email' => 'required|email|max:200|unique:users',
            'password' => 'required|string|min:12|max:72',
        ]);
        if ($validator->fails() || strlen($password) > 72) {
            $this->error($validator->errors()->first() ?: 'Gunakan maksimum 72 byte untuk kata sandi.');

            return self::FAILURE;
        }
        User::create(compact('name', 'email', 'password') + ['role' => User::BUYER]);
        $this->info('Akun Purchasing siap digunakan.');

        return self::SUCCESS;
    }
}
