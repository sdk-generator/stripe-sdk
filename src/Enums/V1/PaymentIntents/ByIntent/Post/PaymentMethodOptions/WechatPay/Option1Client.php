<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentIntents\ByIntent\Post\PaymentMethodOptions\WechatPay;

enum Option1Client: string
{
    case Android = 'android';
    case Ios = 'ios';
    case Web = 'web';
}
