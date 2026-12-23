<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Type107: string
{
    case Card = 'card';
    case CardPresent = 'card_present';
    case InteracPresent = 'interac_present';
}
