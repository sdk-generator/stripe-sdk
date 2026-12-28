<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum SetupAttemptPaymentMethodDetailsCardWalletType: string
{
    case ApplePay = 'apple_pay';
    case GooglePay = 'google_pay';
    case Link = 'link';
}
