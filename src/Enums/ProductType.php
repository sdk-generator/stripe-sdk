<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum ProductType: string
{
    case Merchandise = 'merchandise';
    case Service = 'service';
}
