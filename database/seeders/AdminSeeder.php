<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Test admin kullanıcısı oluştur
        Admin::create([
            'name' => 'Kadriye Admin',
            'email' => 'kadriyeisik666@gmail.com',
            'password' => Hash::make('123456'), // Test şifresi
            'is_active' => true
        ]);

        echo "✅ Admin kullanıcısı oluşturuldu:\n";
        echo "📧 Email: kadriyeisik666@gmail.com\n";
        echo "🔑 Şifre: 123456\n";
    }
}
