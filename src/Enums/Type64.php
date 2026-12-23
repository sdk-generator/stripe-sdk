<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Type64: string
{
    case ApplePay = 'apple_pay';
    case GooglePay = 'google_pay';
    case Link = 'link';
}
