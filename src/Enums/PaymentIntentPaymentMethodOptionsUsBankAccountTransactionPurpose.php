<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentIntentPaymentMethodOptionsUsBankAccountTransactionPurpose: string
{
    case Goods = 'goods';
    case Other = 'other';
    case Services = 'services';
    case Unspecified = 'unspecified';
}
