<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use LogicException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        throw new LogicException('AdminSeeder is disabled. Create an account with the interactive `php artisan admin:create` command.');
    }
}
