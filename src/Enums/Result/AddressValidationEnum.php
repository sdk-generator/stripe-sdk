<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Result;

/**
 * The validation result for the shipping address.
 *
 * Used by:
 * - issuing_card_shipping_address_validation.Result
 */
enum AddressValidationEnum: string
{
    case Indeterminate = 'indeterminate';
    case LikelyDeliverable = 'likely_deliverable';
    case LikelyUndeliverable = 'likely_undeliverable';
}
