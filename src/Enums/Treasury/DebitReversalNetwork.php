<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Treasury;

enum DebitReversalNetwork: string
{
    case Ach = 'ach';
    case Card = 'card';
}
