<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentIntents\Post;

enum AutomaticPaymentMethodsAllowRedirects: string
{
    case Always = 'always';
    case NeverModel = 'never';
}
