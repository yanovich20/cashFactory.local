<?php
namespace App\Services\AnimalTranslator;

use InvalidArgumentException;

class AnimalStrategyFactory
{
    public static function make(string $type): Strategies\AnimalStrategyInterface
    {
        return match (mb_strtolower($type)) {
            'cat', 'кошка' => new Strategies\CatStrategy(),
            'dog', 'собака' => new Strategies\DogStrategy(),
            'cow', 'корова' => new Strategies\CowStrategy(),
            default => throw new InvalidArgumentException("Вид животного '{$type}' не поддерживается."),
        };
    }
}
