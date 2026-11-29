<?php

namespace App\Enums;

enum EquipmentStatus: string
{
    case Available = 'available';
    case Maintenance = 'maintenance';
    case Retired = 'retired';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
