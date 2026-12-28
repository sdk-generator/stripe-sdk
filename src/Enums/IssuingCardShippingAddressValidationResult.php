<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum IssuingCardShippingAddressValidationResult: string
{
    case Indeterminate = 'indeterminate';
    case LikelyDeliverable = 'likely_deliverable';
    case LikelyUndeliverable = 'likely_undeliverable';
}
