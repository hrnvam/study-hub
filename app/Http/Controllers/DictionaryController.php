<?php

namespace App\Http\Controllers;

use App\Contracts\Dictionary;
use App\Exceptions\DictionaryUnavailableException;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DictionaryController extends Controller
{
    public function __construct(private Dictionary $dictionary)
    {
    }

    public function show(Request $request): View
    {
        $validated = $request->validate([
            'word' => ['nullable', 'string', 'max:50', 'regex:/^[A-Za-z][A-Za-z \'-]*$/'],
        ], [
            'word.regex' => 'Please enter a single English word or phrase using letters only.',
        ]);

        $word = $validated['word'] ?? null;
        $entry = null;
        $error = null;

        if ($word) {
            try {
                $entry = $this->dictionary->define($word);
            } catch (DictionaryUnavailableException $e) {
                $error = 'The dictionary is not available right now. Please try again later.';
            }
        }

        return view('dictionary.show', compact('word', 'entry', 'error'));
    }
}
