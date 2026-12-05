<?php

namespace Tests\Feature;

use App\Contracts\Dictionary;
use App\Exceptions\DictionaryUnavailableException;
use App\Services\FreeDictionaryApi;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DictionaryTest extends TestCase
{
    public function test_container_resolves_dictionary_interface_to_the_api_service(): void
    {
        $this->assertInstanceOf(FreeDictionaryApi::class, app(Dictionary::class));
    }

    public function test_definition_from_the_api_is_shown(): void
    {
        Http::fake([
            'api.dictionaryapi.dev/*' => Http::response([[
                'word' => 'deduction',
                'phonetic' => '/dɪˈdʌkʃən/',
                'meanings' => [[
                    'partOfSpeech' => 'noun',
                    'definitions' => [[
                        'definition' => 'The process of reaching a decision by reasoning.',
                        'example' => 'a flawless deduction',
                    ]],
                ]],
            ]]),
        ]);

        $this->get(route('dictionary.show', ['word' => 'Deduction']))
            ->assertOk()
            ->assertSee('deduction')
            ->assertSee('noun')
            ->assertSee('The process of reaching a decision by reasoning.')
            ->assertSee('a flawless deduction');

        Http::assertSent(fn ($request) => str_ends_with($request->url(), '/deduction'));
    }

    public function test_unknown_word_shows_not_found(): void
    {
        Http::fake(['api.dictionaryapi.dev/*' => Http::response(['title' => 'No Definitions Found'], 404)]);

        $this->get(route('dictionary.show', ['word' => 'qwertyzz']))
            ->assertOk()
            ->assertSee('No definition found');
    }

    public function test_api_failure_shows_friendly_message(): void
    {
        Http::fake(fn () => throw new ConnectionException('timeout'));

        $this->get(route('dictionary.show', ['word' => 'river']))
            ->assertOk()
            ->assertSee('The dictionary is not available right now');
    }

    public function test_word_is_validated(): void
    {
        Http::fake();

        $this->get(route('dictionary.show', ['word' => '<script>']))
            ->assertSessionHasErrors('word');

        Http::assertNothingSent();
    }

    public function test_controller_uses_whatever_dictionary_is_bound(): void
    {
        $this->app->instance(Dictionary::class, new class implements Dictionary
        {
            public function define(string $word): ?array
            {
                throw new DictionaryUnavailableException;
            }
        });

        $this->get(route('dictionary.show', ['word' => 'river']))
            ->assertSee('The dictionary is not available right now');
    }
}
