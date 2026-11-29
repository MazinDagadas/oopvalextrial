<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Staff = 'staff';
    case Borrower = 'borrower';

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
