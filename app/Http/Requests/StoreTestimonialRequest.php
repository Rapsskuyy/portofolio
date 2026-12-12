<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Foundation\Http\FormRequest;

class StoreTestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string|Closure>>
     */
    public function rules(): array
    {
        return [
            'website' => ['nullable', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'position' => ['nullable', 'string', 'max:100'],
            'message' => [
                'required',
                'string',
                'min:10',
                'max:1000',
                static function (string $attribute, mixed $value, Closure $fail): void {
                    $linkCount = preg_match_all('/(?:https?:\/\/|www\.)\S+/i', (string) $value);
                    if ($linkCount > 2) {
                        $fail('Pesan tidak boleh memuat lebih dari 2 tautan.');
                    }
                },
            ],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function sanitizedPayload(): array
    {
        return $this->safe()->only(['name', 'email', 'position', 'message', 'rating']);
    }
}
