<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum InvoicePaymentMethodOptionsUsBankAccountLinkedAccountOptionsPermissions: string
{
    case Balances = 'balances';
    case Ownership = 'ownership';
    case PaymentMethod = 'payment_method';
    case Transactions = 'transactions';
}
