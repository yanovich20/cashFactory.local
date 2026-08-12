<?php

namespace App\Services\AnimalTranslator\Strategies;
class DogStrategy implements AnimalStrategyInterface
{
    public function getSpeciesName(): string { return "Собака (Canis lupus familiaris)"; }
    public function getAvailableSounds(): array { return ['лай', 'скуление', 'рычание', 'вой', 'вздох']; }
    public function validateSound(string $sound): bool { return in_array(mb_strtolower($sound), $this->getAvailableSounds()); }

    public function getSystemInstruction(): string {
        return "Вы — эксперт-кинолог. Анализируйте сигналы собак (лай, позы, хвост). "
            . "Опирайтесь на труды Feddersen-Petersen по экспрессивному поведению собак "
            . "и исследования лая Pongrácz (2005) в контексте коммуникации с человеком.";
    }
}
