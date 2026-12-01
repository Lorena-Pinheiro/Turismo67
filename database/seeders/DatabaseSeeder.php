<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Category;
use App\Models\TourismEvent;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $demoAccounts = [
            ['name' => 'Organizador Turismo67', 'email' => 'organizador@turismo67.local', 'role' => UserRole::Organizer],
            ['name' => 'Curador Turismo67', 'email' => 'curador@turismo67.local', 'role' => UserRole::Curator],
            ['name' => 'Administrador Turismo67', 'email' => 'admin@turismo67.local', 'role' => UserRole::Admin],
        ];

        $users = [];
        foreach ($demoAccounts as $account) {
            $user = User::query()->updateOrCreate(
                ['email' => $account['email']],
                ['name' => $account['name'], 'password' => Hash::make('turismo67'), 'active' => true],
            );
            $user->role = $account['role'];
            $user->save();
            $users[$account['role']->value] = $user;
        }

        foreach (['Música', 'Feiras', 'Gastronomia', 'Exposição', 'Teatro', 'Dança'] as $name) {
            Category::query()->updateOrCreate(['name' => $name], ['active' => true]);
        }

        $organizer = $users['organizer'];
        $curator = $users['curator'];
        $music = Category::where('name', 'Música')->firstOrFail();

        TourismEvent::query()->updateOrCreate(
            ['name' => 'Festival Raízes do Cerrado'],
            [
                'organizer_id' => $organizer->id,
                'category_id' => $music->id,
                'reviewed_by' => $curator->id,
                'description' => 'Uma tarde para celebrar os sons, sabores e histórias de Mato Grosso do Sul.',
                'date' => now()->addDays(3)->toDateString(),
                'start_time' => '16:00',
                'end_time' => '22:00',
                'venue' => 'Parque das Nações Indígenas',
                'address' => 'Av. Afonso Pena, s/n — Santa Fé',
                'image' => 'https://images.unsplash.com/photo-1501386761578-eac5c94b800a?auto=format&fit=crop&w=1200&q=85',
                'ticket_type' => 'free',
                'price' => 0,
                'status' => 'approved',
                'featured' => true,
            ],
        );
    }
}
