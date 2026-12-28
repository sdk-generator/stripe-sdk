<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum IssuingCardShippingType: string
{
    case Bulk = 'bulk';
    case Individual = 'individual';
}
