<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentFlowsPrivatePaymentMethodsCardDetailsApiResourceMulticaptureStatus: string
{
    case Available = 'available';
    case Unavailable = 'unavailable';
}
