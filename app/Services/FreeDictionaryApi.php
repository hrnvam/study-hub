<?php

namespace App\Services;

use App\Contracts\Dictionary;
use App\Exceptions\DictionaryUnavailableException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Factory as HttpClient;
use Illuminate\Support\Facades\Cache;

class FreeDictionaryApi implements Dictionary
{
    public function __construct(
        private HttpClient $http,
        private string $baseUrl,
        private int $timeoutSeconds = 5,
    ) {
    }

    public function define(string $word): ?array
    {
        $word = mb_strtolower(trim($word));

        return Cache::remember('dictionary:'.$word, now()->addDay(), fn () => $this->fetch($word));
    }

    private function fetch(string $word): ?array
    {
        try {
            $response = $this->http->timeout($this->timeoutSeconds)
                ->acceptJson()
                ->get(rtrim($this->baseUrl, '/').'/'.rawurlencode($word));
        } catch (ConnectionException $e) {
            throw new DictionaryUnavailableException('The dictionary service could not be reached.', 0, $e);
        }

        if ($response->notFound()) {
            return null;
        }

        if ($response->failed()) {
            throw new DictionaryUnavailableException('The dictionary service returned an error.');
        }

        $entry = $response->json(0);

        return [
            'word' => $entry['word'] ?? $word,
            'phonetic' => $entry['phonetic'] ?? collect($entry['phonetics'] ?? [])->pluck('text')->filter()->first(),
            'meanings' => collect($entry['meanings'] ?? [])->map(fn (array $meaning) => [
                'partOfSpeech' => $meaning['partOfSpeech'] ?? '',
                'definitions' => collect($meaning['definitions'] ?? [])->take(3)->map(fn (array $definition) => [
                    'definition' => $definition['definition'] ?? '',
                    'example' => $definition['example'] ?? null,
                ])->all(),
            ])->all(),
        ];
    }
}
