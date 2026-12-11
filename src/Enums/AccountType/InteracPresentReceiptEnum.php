<?php

declare(strict_types=1);

namespace StripeSDK\Enums\AccountType;

/**
 * The type of account being debited or credited
 *
 * Used by:
 * - payment_method_details_interac_present_receipt.Account_type
 */
enum InteracPresentReceiptEnum: string
{
    case Checking = 'checking';
    case Savings = 'savings';
    case Unknown = 'unknown';
}
