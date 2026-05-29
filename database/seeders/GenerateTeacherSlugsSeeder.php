<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class GenerateTeacherSlugsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::where('type', 'teacher')
            ->whereNull('slug')
            ->each(function ($user) {
                $user->slug = User::generateUniqueSlug($user->name);
                $user->save();
            });
    }
}
