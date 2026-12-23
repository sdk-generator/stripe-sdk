<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum CheckoutAcssDebitPaymentMethodOptionsCurrency: string
{
    case Cad = 'cad';
    case Usd = 'usd';
}
