<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Issuing;

enum CardType: string
{
    case Physical = 'physical';
    case Virtual = 'virtual';
}
