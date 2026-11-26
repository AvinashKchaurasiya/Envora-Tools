<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(ImageEditorSeeder::class);
        $this->call(ImageResizerSeeder::class);
        $this->call(ImageConverterSeeder::class);

        if (config('admin.email') && config('admin.password')) {
            User::query()->updateOrCreate(
                ['email' => config('admin.email')],
                ['name' => config('admin.name'), 'password' => config('admin.password'), 'is_admin' => true],
            );
        }
    }
}
