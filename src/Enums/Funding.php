<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Funding: string
{
    case Card = 'card';
    case Points = 'points';
}
