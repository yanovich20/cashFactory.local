<?php

namespace App\Services\AnimalTranslator\Strategies;

class CowStrategy implements AnimalStrategyInterface
{
    public function getSpeciesName(): string { return "Корова (Bos taurus)"; }
    public function getAvailableSounds(): array { return ['мычание', 'фырканье', 'реветь', 'сопение']; }
    public function validateSound(string $sound): bool { return in_array(mb_strtolower($sound), $this->getAvailableSounds()); }

    public function getSystemInstruction(): string {
        return "Вы — специалист по поведению крупного рогатого скота. Анализируйте сигналы коров. "
            . "Опирайтесь на исследования Green (2019) об индивидуальной вокализации коров "
            . "и работы Padilla de la Torre (2014) об акустическом выражении эмоций у скота.";
    }
}
