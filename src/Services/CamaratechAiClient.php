<?php

namespace Camaratech\AiClient\Services;

use Camaratech\AiClient\Support\PayloadBuilder;
use Illuminate\Http\Client\Factory as HttpClientFactory;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class CamaratechAiClient
{
    public function __construct(
        private HttpClientFactory $http,
        private string $baseUrl,
        private ?string $apiKey,
        private ?string $unitToken,
        private ?string $clientDomain = null,
        private int $timeout = 30,
    ) {
        if (!$this->apiKey) {
            throw new RuntimeException('API key não configurada. Defina CAMARATECH_AI_API_KEY no .env.');
        }

        if (!$this->unitToken) {
            throw new RuntimeException('Token da unidade não configurado. Defina CAMARATECH_AI_UNIT_TOKEN no .env.');
        }
    }

    /**
     * Chama o endpoint /api/ai/generate e retorna o payload decodificado.
     *
     * @param  array{
     *      prompt:string,
     *      provider?:string,
     *      model?:string,
     *      max_tokens?:int,
     *      temperature?:float,
     *      metadata?:array<string,mixed>
     *  }  $data
     */
    public function generate(array $data): array
    {
        $payload = PayloadBuilder::fromArray($data)->toArray();

        $response = $this->request()
            ->post('/api/ai/generate', $payload);

        $this->throwIfFailed($response);

        return $response->json();
    }

    /**
     * Retorna instância de Http client com headers/base configurados.
     */
    protected function request(): \Illuminate\Http\Client\PendingRequest
    {
        $request = $this->http
            ->baseUrl($this->baseUrl)
            ->timeout($this->timeout)
            ->acceptJson()
            ->withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'X-Unit-Token' => $this->unitToken,
                'Content-Type' => 'application/json',
            ]);

        if ($this->clientDomain) {
            $request->withHeaders([
                'X-Client-Domain' => $this->clientDomain,
            ]);
        }

        return $request;
    }

    /**
     * Lança exceção amigável caso o response venha em erro.
     */
    protected function throwIfFailed(Response $response): void
    {
        if ($response->successful()) {
            return;
        }

        $json = $response->json();

        if ($response->status() === 422 && isset($json['errors'])) {
            throw ValidationException::withMessages($json['errors']);
        }

        $message = Arr::get($json, 'error') ?? Arr::get($json, 'message') ?? 'Erro ao chamar serviço de IA.';

        throw new RuntimeException(sprintf(
            '%s (status %s)',
            $message,
            $response->status()
        ));
    }
}

