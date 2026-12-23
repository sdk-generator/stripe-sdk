<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum InboundTransfersPaymentMethodDetailsUsBankAccountAccountType: string
{
    case Checking = 'checking';
    case Savings = 'savings';
}
