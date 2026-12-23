<?php
declare(strict_types=1);

namespace StripeSDK\Enums\ThreeDSecure;

enum AuthenticationMessageCategory: string
{
    case NonPaymentAuthentication = 'non_payment_authentication';
    case PaymentAuthentication = 'payment_authentication';
}
