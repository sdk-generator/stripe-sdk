<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TreasurySharedResourceInitiatingPaymentMethodDetailsInitiatingPaymentMethodDetailsType: string
{
    case Balance = 'balance';
    case FinancialAccount = 'financial_account';
    case IssuingCard = 'issuing_card';
    case Stripe = 'stripe';
    case UsBankAccount = 'us_bank_account';
}
