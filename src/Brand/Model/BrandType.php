<?php

declare(strict_types=1);

namespace App\Brand\Model;

enum BrandType: string
{
    case Regular = 'Regular';
    case Premium = 'Premium';
    case Supreme = 'Supreme';
}
