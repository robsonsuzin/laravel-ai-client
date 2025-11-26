# Camaratech Laravel AI Client

Pacote oficial para consumir os serviços de IA da Camaratech em aplicações Laravel.

## Instalação

```bash
composer require camaratech/laravel-ai-client
```

Publique o arquivo de configuração (opcional):

```bash
php artisan vendor:publish --tag=camaratech-ai-config
```

## Configuração

Defina as variáveis no `.env`:

```
CAMARATECH_AI_BASE_URL=https://api.camaratech.ai
CAMARATECH_AI_API_KEY=seu_api_token
CAMARATECH_AI_UNIT_TOKEN=token_da_unidade
CAMARATECH_AI_CLIENT_DOMAIN=https://meuportal.gov.br
CAMARATECH_AI_TIMEOUT=30
```

## Uso

### Via Facade

```php
use CamaratechAi;

$result = CamaratechAi::generate([
    'prompt' => 'Gerar indicação legislativa...',
    'provider' => 'claude',
]);

if (! $result['success']) {
    logger()->error('Falha na IA', $result);
}
```

### Via injeção de dependência

```php
use Camaratech\AiClient\Services\CamaratechAiClient;

class GenerateIndication
{
    public function __construct(private CamaratechAiClient $ai) {}

    public function handle(): void
    {
        $response = $ai->generate([
            'prompt' => '...',
            'metadata' => ['context' => 'Indicação'],
        ]);
    }
}
```

## Licença

MIT.

