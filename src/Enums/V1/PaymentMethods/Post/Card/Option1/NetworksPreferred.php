<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentMethods\Post\Card\Option1;

enum NetworksPreferred: string
{
    case CartesBancaires = 'cartes_bancaires';
    case Mastercard = 'mastercard';
    case Visa = 'visa';
}
