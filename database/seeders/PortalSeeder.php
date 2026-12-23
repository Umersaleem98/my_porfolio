<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class PortalSeeder extends Seeder
{
    public function run(): void
    {
        if (User::whereEmail('admin@gmail.com')->exists()) return;
        $password = app()->isLocal() ? env('PORTAL_INITIAL_PASSWORD') : getenv('PORTAL_INITIAL_PASSWORD');
        if (!$password || (!app()->isLocal() && strlen((string) $password) < 20)) {
            throw new \RuntimeException('Provide a unique initial credential.');
        }
        User::forceCreate(['name'=>'Umer Saleem','email'=>'admin@gmail.com',
            'password'=>$password,'is_admin'=>true,'must_change'=>true]);
    }
}
