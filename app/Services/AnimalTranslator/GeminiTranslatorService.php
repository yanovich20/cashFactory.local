<?php
namespace App\Services\AnimalTranslator;

use Gemini;
use Gemini\Data\Schema;
use Gemini\Data\Content;
use Gemini\Data\GenerationConfig; // Импортируем класс конфигурации генерации
use Gemini\Enums\DataType;
use Gemini\Enums\ResponseMimeType; // Импортируем Enum для типов MIME
use App\Services\AnimalTranslator\Strategies\AnimalStrategyInterface;
use Illuminate\Support\Facades\Log;
use Exception;

class GeminiTranslatorService
{
    protected string $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.key') ?? '';
        if (empty($this->apiKey)) {
            throw new Exception("Ключ API Gemini отсутствует в config/services.php");
        }
    }

    public function translate(AnimalStrategyInterface $animal, string $soundType, string $behavior, string $context): array
    {
        // Инициализируем клиент Gemini
        $client = Gemini::client($this->apiKey);

        // Настраиваем схему валидации JSON-структуры
        $responseSchema = new Schema(
            type: DataType::OBJECT,
            properties: [
                'probable_translation' => new Schema(
                    type: DataType::STRING,
                    description: 'Наиболее вероятный перевод сигнала. Если данных мало, написать: Недостаточно данных для точной интерпретации'
                ),
                'confidence_score' => new Schema(
                    type: DataType::NUMBER,
                    description: 'Уровень уверенности от 0.0 до 1.0. Установите 0.0, если данных мало.'
                ),
                'alternative_interpretations' => new Schema(
                    type: DataType::ARRAY,
                    items: new Schema(type: DataType::STRING),
                    description: 'Список альтернативных трактовок.'
                ),
                'scientific_source' => new Schema(
                    type: DataType::STRING,
                    description: 'Реальный научный этологический источник (автор, год), подтверждающий перевод.'
                ),
            ],
            required: ['probable_translation', 'confidence_score', 'alternative_interpretations', 'scientific_source']
        );

        $userPrompt = "Вид: " . $animal->getSpeciesName() . "\n"
            . "Звук: {$soundType}\n"
            . "Поведение: {$behavior}\n"
            . "Контекст: {$context}";

        try {
            // Парсим строку в DTO-объект контента
            $systemInstructionContent = Content::parse($animal->getSystemInstruction());

            // ИСПРАВЛЕНО: Объединяем MIME тип и схему JSON в объект GenerationConfig
            $generationConfig = new GenerationConfig(
                responseMimeType: ResponseMimeType::APPLICATION_JSON,
                responseSchema: $responseSchema
            );

            // Отправляем запрос через SDK, используя правильную цепочку методов
            $response = $client->generativeModel(model: 'gemini-3.5-flash-lite')
                ->withSystemInstruction($systemInstructionContent)
                ->withGenerationConfig($generationConfig) // Передаем настройки генерации здесь
                ->generateContent($userPrompt);

            return json_decode($response->text(), true) ?? throw new Exception("Ошибка структуры JSON.");

        } catch (Exception $e) {
            Log::error("Ошибка Gemini PHP SDK: " . $e->getMessage());
            throw new Exception("Не удалось получить ответ от нейросети. Детали: " . $e->getMessage());
        }
    }
}
