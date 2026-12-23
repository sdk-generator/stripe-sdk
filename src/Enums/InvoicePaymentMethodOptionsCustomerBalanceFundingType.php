<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum InvoicePaymentMethodOptionsCustomerBalanceFundingType: string
{
    case BankTransfer = 'bank_transfer';
}
