<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentLinksResourcePaymentMethodReuseAgreementPosition: string
{
    case Auto = 'auto';
    case Hidden = 'hidden';
}
