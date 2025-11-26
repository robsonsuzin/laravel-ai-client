<?php

namespace Camaratech\AiClient;

use Camaratech\AiClient\Services\CamaratechAiClient;
use Illuminate\Support\ServiceProvider;
use Illuminate\Http\Client\Factory as HttpClientFactory;

class CamaratechAiServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/camaratech-ai.php', 'camaratech-ai');

        $this->app->singleton(CamaratechAiClient::class, function ($app) {
            $config = $app['config']->get('camaratech-ai');

            return new CamaratechAiClient(
                http: $app->make(HttpClientFactory::class),
                baseUrl: $config['base_url'],
                apiKey: $config['api_key'],
                unitToken: $config['unit_token'],
                clientDomain: $config['client_domain'] ?? null,
                timeout: (int) $config['timeout']
            );
        });

        $this->app->alias(CamaratechAiClient::class, 'camaratech-ai');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/camaratech-ai.php' => config_path('camaratech-ai.php'),
        ], 'camaratech-ai-config');
    }
}

