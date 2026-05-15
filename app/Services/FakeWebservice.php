<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class FakeWebservice
{
    public function send(): bool
    {
        Log::info('Fake webservice called');

        return true;
    }
}