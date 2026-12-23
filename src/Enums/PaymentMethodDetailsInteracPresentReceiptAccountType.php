<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentMethodDetailsInteracPresentReceiptAccountType: string
{
    case Checking = 'checking';
    case Savings = 'savings';
    case Unknown = 'unknown';
}
