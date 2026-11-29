<?php

namespace App\Domain\Penalties;

/** ABSTRACTION: callers only know "give me a type, an amount and a reason". */
abstract class PenaltyCalculator
{
    abstract public function type(): string;

    abstract public function amount(): float;

    abstract public function reason(): string;
}
