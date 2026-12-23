<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum CheckoutCustomerBalancePaymentMethodOptionsFundingType: string
{
    case BankTransfer = 'bank_transfer';
}
