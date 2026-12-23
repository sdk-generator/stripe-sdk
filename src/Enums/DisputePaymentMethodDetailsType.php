<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum DisputePaymentMethodDetailsType: string
{
    case AmazonPay = 'amazon_pay';
    case Card = 'card';
    case Klarna = 'klarna';
    case Paypal = 'paypal';
}
