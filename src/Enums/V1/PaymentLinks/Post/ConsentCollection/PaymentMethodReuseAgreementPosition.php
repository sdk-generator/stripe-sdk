<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentLinks\Post\ConsentCollection;

enum PaymentMethodReuseAgreementPosition: string
{
    case Auto = 'auto';
    case Hidden = 'hidden';
}
