<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentMethods\ByPaymentMethod\Post\Card;

enum NetworksPreferred: string
{
    case Valuee3b0c44298fc = '';
    case CartesBancaires = 'cartes_bancaires';
    case Mastercard = 'mastercard';
    case Visa = 'visa';
}
