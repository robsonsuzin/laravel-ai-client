<?php

namespace Camaratech\AiClient\Facades;

use Camaratech\AiClient\Services\CamaratechAiClient;
use Illuminate\Support\Facades\Facade;

class CamaratechAi extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return CamaratechAiClient::class;
    }
}

