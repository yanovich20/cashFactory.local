<?php

namespace App\Services\AnimalTranslator\Strategies;

interface AnimalStrategyInterface
{
public function getSystemInstruction(): string;
public function getSpeciesName(): string;
public function getAvailableSounds(): array;
public function validateSound(string $sound): bool;
}
