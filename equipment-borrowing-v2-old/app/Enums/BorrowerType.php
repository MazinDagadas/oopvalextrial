<?php

namespace App\Enums;

enum BorrowerType: string
{
    case Student = 'student';
    case Faculty = 'faculty';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
