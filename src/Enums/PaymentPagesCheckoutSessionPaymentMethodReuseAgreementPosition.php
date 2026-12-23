<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentPagesCheckoutSessionPaymentMethodReuseAgreementPosition: string
{
    case Auto = 'auto';
    case Hidden = 'hidden';
}
