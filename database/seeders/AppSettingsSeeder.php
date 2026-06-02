<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AppSettings; // adjust if your AppSettings is in a different namespace

class AppSettingsSeeder extends Seeder
{
    public function run()
    {
        AppSettings::set('app_name', 'MediGo');
    }
}
