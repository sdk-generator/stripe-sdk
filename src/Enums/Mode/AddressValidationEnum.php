<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Mode;

/**
 * The address validation capabilities to use.
 *
 * Used by:
 * - issuing_card_shipping_address_validation.Mode
 * - V1.Issuing.Cards.Post.Shipping.Address_validation.Mode
 * - V1.Issuing.Cards.ByCard.Post.Shipping.Address_validation.Mode
 */
enum AddressValidationEnum: string
{
    case Disabled = 'disabled';
    case NormalizationOnly = 'normalization_only';
    case ValidationAndNormalization = 'validation_and_normalization';
}
