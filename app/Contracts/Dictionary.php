<?php

namespace App\Contracts;

use App\Exceptions\DictionaryUnavailableException;

interface Dictionary
{
    /**
     * @return array{word: string, phonetic: ?string, meanings: list<array{partOfSpeech: string, definitions: list<array{definition: string, example: ?string}>}>}|null
     *
     * @throws DictionaryUnavailableException
     */
    public function define(string $word): ?array;
}
