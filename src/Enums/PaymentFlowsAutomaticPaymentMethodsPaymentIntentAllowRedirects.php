<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentFlowsAutomaticPaymentMethodsPaymentIntentAllowRedirects: string
{
    case Always = 'always';
    case NeverModel = 'never';
}
