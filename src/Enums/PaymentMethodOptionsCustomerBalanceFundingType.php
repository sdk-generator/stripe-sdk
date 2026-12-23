<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentMethodOptionsCustomerBalanceFundingType: string
{
    case BankTransfer = 'bank_transfer';
}
