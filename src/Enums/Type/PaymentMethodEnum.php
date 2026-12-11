<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Simulated payment type.
 *
 * Used by:
 * - V1.TestHelpers.Terminal.Readers.ByReader.PresentPaymentMethod.Post.Type
 */
enum PaymentMethodEnum: string
{
    case Card = 'card';
    case CardPresent = 'card_present';
    case InteracPresent = 'interac_present';
}
