<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum DebitReversalNetwork: string
{
    case Ach = 'ach';
    case Card = 'card';
}
