<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Issuing;

enum CardStatus: string
{
    case Active = 'active';
    case Canceled = 'canceled';
    case Inactive = 'inactive';
}
