<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum CardType: string
{
    case Physical = 'physical';
    case Virtual = 'virtual';
}
