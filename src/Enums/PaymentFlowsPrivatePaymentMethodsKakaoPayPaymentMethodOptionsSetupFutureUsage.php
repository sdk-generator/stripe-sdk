<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentFlowsPrivatePaymentMethodsKakaoPayPaymentMethodOptionsSetupFutureUsage: string
{
    case None = 'none';
    case OffSession = 'off_session';
}
