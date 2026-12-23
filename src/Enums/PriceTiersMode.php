<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PriceTiersMode: string
{
    case Graduated = 'graduated';
    case Volume = 'volume';
}
