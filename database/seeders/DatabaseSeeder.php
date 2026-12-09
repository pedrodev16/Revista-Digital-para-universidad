<?php

namespace Database\Seeders;

use App\Models\{Campus,Category,Program,User};
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (['Institucional','Académica','Investigación','Vida universitaria','Comunidad'] as $name) Category::firstOrCreate(['name'=>$name],['slug'=>\Illuminate\Support\Str::slug($name)]);
        foreach (['Sede principal','Sede norte','Sede sur'] as $name) Campus::firstOrCreate(['name'=>$name],['slug'=>\Illuminate\Support\Str::slug($name)]);
        foreach (['Programa de formación','Investigación','Extensión universitaria'] as $name) Program::firstOrCreate(['name'=>$name],['slug'=>\Illuminate\Support\Str::slug($name)]);
        $email=config('admin.initial_email'); $password=config('admin.initial_password');
       // if (!$email || !filter_var($email,FILTER_VALIDATE_EMAIL) || !$password || strlen($password)<12) throw new \RuntimeException('Configure un ADMIN_EMAIL válido y un ADMIN_PASSWORD de al menos 12 caracteres antes de ejecutar db:seed.');
        User::firstOrCreate(['email'=>'pedro@gmail.com'],['name'=>config('admin.initial_name'),'password'=>'Lol2024.']);
    }
}
