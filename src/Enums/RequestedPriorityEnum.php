<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Requested routing priority
 *
 * Used by:
 * - payment_method_options_card_present_routing.Requested_priority
 * - V1.PaymentIntents.Post.Payment_method_options.Card_present.Routing.Requested_priority
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_options.Card_present.Routing.Requested_priority
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_options.Card_present.Routing.Requested_priority
 */
enum RequestedPriorityEnum: string
{
    case Domestic = 'domestic';
    case International = 'international';
}
