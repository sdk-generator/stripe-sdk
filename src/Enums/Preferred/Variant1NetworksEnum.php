<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Preferred;

/**
 * Used by:
 * - PaymentMethodsCardDTOVariant1.Networks.Preferred
 * - TokensCardDTOVariant1.Networks.Preferred
 */
enum Variant1NetworksEnum: string
{
    case CartesBancaires = 'cartes_bancaires';
    case Mastercard = 'mastercard';
    case Visa = 'visa';
}
