<?php

namespace App\Providers;

use Illuminate\Support\Facades\DB;
use App\Models\Config;

class ConfigService
{
    public function getSetting(int $active = 1)
    {
        return Config::where('active', '=', $active)->orderBy('year', 'DESC')->first();
    }
}
