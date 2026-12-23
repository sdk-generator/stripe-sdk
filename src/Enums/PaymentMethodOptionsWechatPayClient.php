<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentMethodOptionsWechatPayClient: string
{
    case Android = 'android';
    case Ios = 'ios';
    case Web = 'web';
}
