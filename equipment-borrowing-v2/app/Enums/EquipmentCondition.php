<?php

namespace App\Enums;

enum EquipmentCondition: string
{
    case Good = 'good';
    case Fair = 'fair';
    case Damaged = 'damaged';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
