<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions;

enum AcssDebitCurrency: string
{
    case Cad = 'cad';
    case Usd = 'usd';
}
