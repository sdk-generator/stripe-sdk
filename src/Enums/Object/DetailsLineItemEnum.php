<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - payment_intent_amount_details_line_item.Object
 */
enum DetailsLineItemEnum: string
{
    case PaymentIntentAmountDetailsLineItem = 'payment_intent_amount_details_line_item';
}
