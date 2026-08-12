<?php

namespace App\Services\AnimalTranslator\Strategies;

class CatStrategy implements AnimalStrategyInterface
{
    public function getSpeciesName(): string { return "Кошка (Felis catus)"; }
    public function getAvailableSounds(): array { return ['мяуканье', 'мурлыканье', 'шипение', 'урчание', 'завывание']; }
    public function validateSound(string $sound): bool { return in_array(mb_strtolower($sound), $this->getAvailableSounds()); }

    public function getSystemInstruction(): string {
        return "Вы — эксперт по поведению кошачьих. Анализируйте сигналы кошек. "
            . "Опирайтесь на исследования вокализации кошек McComb (2009) о 'просящем мурлыканье' "
            . "и Schötz (2019) о фонетике мяуканья в разных контекстах.";
    }
}
