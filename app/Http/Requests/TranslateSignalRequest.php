<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Services\AnimalTranslator\AnimalStrategyFactory;
use Exception;

class TranslateSignalRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'species' => 'required|string|in:кошка,собака,корова,cat,dog,cow',
            'sound_type' => 'required|string',
            'behavior' => 'required|string|min:5',
            'context' => 'required|string|min:5',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->has('species') && $this->has('sound_type')) {
                try {
                    $animal = AnimalStrategyFactory::make($this->species);
                    if (!$animal->validateSound($this->sound_type)) {
                        $allowed = implode(', ', $animal->getAvailableSounds());
                        $validator->errors()->add('sound_type', "Для этого животного разрешены только звуки: {$allowed}.");
                    }
                } catch (Exception $e) {
                    $validator->errors()->add('species', "Недопустимый вид животного.");
                }
            }
        });
    }
}
