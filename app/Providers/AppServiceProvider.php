<?php

namespace App\Providers;

use App\Contracts\Dictionary;
use App\Services\FreeDictionaryApi;
use Illuminate\Http\Client\Factory as HttpClient;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Dictionary::class, fn ($app) => new FreeDictionaryApi(
            $app->make(HttpClient::class),
            config('services.dictionary.url'),
            config('services.dictionary.timeout'),
        ));
    }

    public function boot(): void
    {
        //
    }
}
