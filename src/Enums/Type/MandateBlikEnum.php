<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Type of the mandate.
 *
 * Used by:
 * - mandate_blik.Type
 * - payment_intent_payment_method_options_mandate_options_blik.Type
 * - setup_intent_payment_method_options_mandate_options_blik.Type
 */
enum MandateBlikEnum: string
{
    case OffSession = 'off_session';
}
