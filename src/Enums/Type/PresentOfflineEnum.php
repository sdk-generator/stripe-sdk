<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The method used to process this payment method offline. Only deferred is allowed.
 *
 * Used by:
 * - payment_method_details_card_present_offline.Type
 */
enum PresentOfflineEnum: string
{
    case Deferred = 'deferred';
}
