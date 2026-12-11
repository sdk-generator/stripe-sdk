<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Preferred;

/**
 * Used by:
 * - V1.PaymentMethods.ByPaymentMethod.Post.Card.Networks.Preferred
 */
enum CardNetworksEnum: string
{
    case Empty_ = '';
    case CartesBancaires = 'cartes_bancaires';
    case Mastercard = 'mastercard';
    case Visa = 'visa';
}
