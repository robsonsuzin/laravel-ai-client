<?php

namespace Camaratech\AiClient\Support;

use Illuminate\Support\Arr;

class PayloadBuilder
{
    /**
     * @param  array<string,mixed>  $data
     */
    public static function fromArray(array $data): self
    {
        return new self($data);
    }

    /**
     * @param  array<string,mixed>  $data
     */
    private function __construct(private array $data)
    {
    }

    public function toArray(): array
    {
        return array_filter([
            'prompt' => Arr::get($this->data, 'prompt'),
            'provider' => Arr::get($this->data, 'provider'),
            'model' => Arr::get($this->data, 'model'),
            'max_tokens' => Arr::get($this->data, 'max_tokens'),
            'temperature' => Arr::get($this->data, 'temperature'),
            'metadata' => Arr::get($this->data, 'metadata'),
        ], static fn ($value) => $value !== null);
    }
}

