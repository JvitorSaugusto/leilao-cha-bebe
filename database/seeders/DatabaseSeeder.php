<?php

namespace Database\Seeders;

use App\Models\GiftItem;
use App\Models\Prize;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@cha.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('12345678'),
                'avatar_seed' => 'Admin',
                'balance' => 1000,
                'is_admin' => true,
            ]
        );

        $items = [
            ['name' => 'Pacote de fraldas', 'virtual_value' => 500],
            ['name' => 'Lenço umedecido', 'virtual_value' => 150],
            ['name' => 'Pomada para assaduras', 'virtual_value' => 200],
            ['name' => 'Roupinha / body', 'virtual_value' => 300],
        ];

        foreach ($items as $item) {
            GiftItem::firstOrCreate(['name' => $item['name']], $item);
        }

        $prizes = [
            ['name' => 'Kit Banho do Bebê', 'initial_value' => 50, 'display_order' => 1, 'status' => 'pending'],
            ['name' => 'Vale Jantar a Dois', 'initial_value' => 100, 'display_order' => 2, 'status' => 'pending'],
            ['name' => 'Cesta de Chocolates', 'initial_value' => 50, 'display_order' => 3, 'status' => 'pending'],
            ['name' => 'Kit Café da Manhã', 'initial_value' => 80, 'display_order' => 4, 'status' => 'pending'],
            ['name' => 'Day Spa para a Mamãe', 'initial_value' => 150, 'display_order' => 5, 'status' => 'pending'],
        ];

        foreach ($prizes as $prize) {
            Prize::firstOrCreate(['name' => $prize['name']], $prize);
        }

        Setting::firstOrCreate(['key' => 'timer_seconds'], ['value' => '60']);
        Setting::firstOrCreate(['key' => 'round_ends_at'], ['value' => null]);
    }
}