<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Customer;
use App\Models\Ticket;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        // Создаём менеджера
        $user = User::factory()->create([
            'name' => 'Admin Manager',
            'email' => 'admin@crm.test',
            'password' => bcrypt('password'),
        ]);

        // Несколько клиентов
        $customers = Customer::factory(5)->create();

        // Несколько заявок
        foreach ($customers as $customer) {
            Ticket::factory()->count(2)->create([
                'customer_id' => $customer->id,
            ]);
        }
    }
}