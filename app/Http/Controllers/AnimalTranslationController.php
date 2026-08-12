<?php
namespace App\Http\Controllers;

use App\Http\Requests\TranslateSignalRequest;
use App\Services\AnimalTranslator\AnimalStrategyFactory;
use App\Services\AnimalTranslator\GeminiTranslatorService;
use App\Models\AnimalTranslationLog;
use Illuminate\Http\JsonResponse;
use Exception;

class AnimalTranslationController extends Controller
{
    protected GeminiTranslatorService $translator;

    public function __construct(GeminiTranslatorService $translator)
    {
        $this->translator = $translator;
    }

    public function __invoke(TranslateSignalRequest $request): JsonResponse
    {
        try {
            $animal = AnimalStrategyFactory::make($request->input('species'));

            $result = $this->translator->translate(
                $animal,
                $request->input('sound_type'),
                $request->input('behavior'),
                $request->input('context')
            );

            // Логируем успешный/неуспешный перевод в базу данных
            AnimalTranslationLog::create(array_merge($request->validated(), $result));

            return response()->json(['success' => true, 'data' => $result]);

        } catch (Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 400);
        }
    }
}
