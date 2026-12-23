<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum MerchandiseOrServices: string
{
    case Merchandise = 'merchandise';
    case Services = 'services';
}
