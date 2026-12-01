<?php

namespace App\Http\Requests;

class UpdatePostRequest extends StorePostRequest
{
    /**
     * Ті самі правила, що й при створенні, плюс прапорець для видалення картинки.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'remove_image' => ['nullable', 'boolean'],
        ];
    }
}
